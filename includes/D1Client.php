<?php
/**
 * Cloudflare D1 (SQLite) HTTP REST API Client.
 * Supports parameterized `?` bindings, atomic batch() execution,
 * cURL transport with TLS file_get_contents stream fallback, and ping().
 */

require_once __DIR__ . '/env.php';

class D1Client
{
    private string $accountId;
    private string $apiToken;
    private string $databaseId;
    private string $endpoint;
    private int $timeout;

    public function __construct(
        ?string $accountId = null,
        ?string $apiToken = null,
        ?string $databaseId = null,
        int $timeout = 20
    ) {
        $this->accountId = trim((string)($accountId ?? env_get(['CF_ACCOUNT_ID', 'CLOUDFLARE_ACCOUNT_ID'], '')));
        $this->apiToken = trim((string)($apiToken ?? env_get(['CF_API_TOKEN', 'CLOUDFLARE_API_TOKEN'], '')));
        $this->databaseId = trim((string)($databaseId ?? env_get(['CF_D1_DATABASE_ID', 'CLOUDFLARE_D1_DATABASE_ID', 'D1_DATABASE_ID'], '')));
        $this->timeout = $timeout;

        if ($this->accountId === '' || $this->apiToken === '' || $this->databaseId === '') {
            throw new RuntimeException('Cloudflare D1 credentials are missing. Configure CF_ACCOUNT_ID, CF_API_TOKEN, and CF_D1_DATABASE_ID.');
        }

        $this->endpoint = sprintf(
            'https://api.cloudflare.com/client/v4/accounts/%s/d1/database/%s/query',
            rawurlencode($this->accountId),
            rawurlencode($this->databaseId)
        );
    }

    /**
     * Execute a single SQL statement with optional positional `?` parameters.
     *
     * @return array{results: array<int, array<string, mixed>>, meta: array<string, mixed>, success: bool}
     */
    public function query(string $sql, array $params = []): array
    {
        $payload = ['sql' => $sql];
        if (!empty($params)) {
            $payload['params'] = array_values($this->normalizeParams($params));
        }

        $decoded = $this->request($payload);
        $first = $decoded['result'][0] ?? null;
        if (!is_array($first) || empty($first['success'])) {
            throw new RuntimeException('Cloudflare D1 query failed: ' . $this->extractError($decoded));
        }

        return [
            'results' => $first['results'] ?? [],
            'meta'    => $first['meta'] ?? [],
            'success' => true,
        ];
    }

    /**
     * Execute multiple SQL statements atomically in one D1 batch request.
     *
     * @param array<int, array{sql: string, params?: array<int, mixed>}> $statements
     * @return array<int, array{results: array<int, array<string, mixed>>, meta: array<string, mixed>, success: bool}>
     */
    public function batch(array $statements): array
    {
        if (empty($statements)) {
            return [];
        }

        $batchItems = [];
        foreach ($statements as $stmt) {
            if (!isset($stmt['sql']) || trim((string)$stmt['sql']) === '') {
                throw new InvalidArgumentException('Each batch statement must include a non-empty sql string.');
            }
            $item = ['sql' => (string)$stmt['sql']];
            if (!empty($stmt['params']) && is_array($stmt['params'])) {
                $item['params'] = array_values($this->normalizeParams($stmt['params']));
            }
            $batchItems[] = $item;
        }

        $decoded = $this->request(['batch' => $batchItems]);
        $results = $decoded['result'] ?? [];
        if (!is_array($results)) {
            throw new RuntimeException('Cloudflare D1 batch returned unexpected payload.');
        }

        $out = [];
        foreach ($results as $entry) {
            if (!is_array($entry) || empty($entry['success'])) {
                throw new RuntimeException('Cloudflare D1 batch statement failed: ' . $this->extractError($decoded));
            }
            $out[] = [
                'results' => $entry['results'] ?? [],
                'meta'    => $entry['meta'] ?? [],
                'success' => true,
            ];
        }

        return $out;
    }

    /**
     * Return all rows as associative arrays (or stdClass objects if $asObject = true).
     */
    public function fetchAll(string $sql, array $params = [], bool $asObject = false): array
    {
        $res = $this->query($sql, $params);
        if (!$asObject) {
            return $res['results'];
        }
        return array_map(static fn(array $row): object => (object)$row, $res['results']);
    }

    /**
     * Return a single row or null.
     */
    public function fetchOne(string $sql, array $params = [], bool $asObject = false): array|object|null
    {
        $res = $this->query($sql, $params);
        if (empty($res['results'])) {
            return null;
        }
        $row = $res['results'][0];
        return $asObject ? (object)$row : $row;
    }

    /**
     * Return the first column of the first row.
     */
    public function fetchValue(string $sql, array $params = [], mixed $default = null): mixed
    {
        $row = $this->fetchOne($sql, $params, false);
        if ($row === null || empty($row)) {
            return $default;
        }
        $values = array_values($row);
        return $values[0] ?? $default;
    }

    /**
     * Execute INSERT/UPDATE/DELETE and return meta (changes, last_row_id).
     *
     * @return array{changes: int, last_row_id: int|string|null, meta: array<string, mixed>}
     */
    public function execute(string $sql, array $params = []): array
    {
        $res = $this->query($sql, $params);
        $meta = $res['meta'] ?? [];
        return [
            'changes'     => (int)($meta['changes'] ?? 0),
            'last_row_id' => $meta['last_row_id'] ?? null,
            'meta'        => $meta,
        ];
    }

    /**
     * Health check against live Cloudflare D1 database.
     */
    public function ping(): bool
    {
        $val = $this->fetchValue('SELECT 1 AS ok');
        return (int)$val === 1;
    }

    private function normalizeParams(array $params): array
    {
        return array_map(static function ($value) {
            if (is_bool($value)) {
                return $value ? 1 : 0;
            }
            if ($value === null || is_int($value) || is_float($value) || is_string($value)) {
                return $value;
            }
            return (string)$value;
        }, $params);
    }

    private function request(array $payload): array
    {
        $body = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($body === false) {
            throw new RuntimeException('Failed to encode D1 JSON payload: ' . json_last_error_msg());
        }

        if (extension_loaded('curl')) {
            [$statusCode, $rawResponse, $transportError] = $this->sendWithCurl($body);
        } else {
            [$statusCode, $rawResponse, $transportError] = $this->sendWithStream($body);
        }

        if ($rawResponse === false || $rawResponse === '') {
            throw new RuntimeException('Cloudflare D1 transport error: ' . ($transportError ?: 'empty response'));
        }

        $decoded = json_decode($rawResponse, true);
        if (!is_array($decoded)) {
            throw new RuntimeException("Cloudflare D1 returned invalid JSON (HTTP {$statusCode}).");
        }

        if ($statusCode >= 400 || empty($decoded['success'])) {
            throw new RuntimeException("Cloudflare D1 API error (HTTP {$statusCode}): " . $this->extractError($decoded));
        }

        return $decoded;
    }

    private function sendWithCurl(string $body): array
    {
        $ch = curl_init($this->endpoint);
        if ($ch === false) {
            return [0, false, 'curl_init failed'];
        }

        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $this->apiToken,
                'Content-Type: application/json',
                'Accept: application/json',
            ],
            CURLOPT_POSTFIELDS     => $body,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT        => $this->timeout,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ]);

        $response = curl_exec($ch);
        $statusCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        return [$statusCode, $response, $error];
    }

    private function sendWithStream(string $body): array
    {
        $headers = implode("\r\n", [
            'Authorization: Bearer ' . $this->apiToken,
            'Content-Type: application/json',
            'Accept: application/json',
            'Content-Length: ' . strlen($body),
        ]);

        $context = stream_context_create([
            'http' => [
                'method'        => 'POST',
                'header'        => $headers,
                'content'       => $body,
                'timeout'       => $this->timeout,
                'ignore_errors' => true,
            ],
            'ssl' => [
                'verify_peer'      => true,
                'verify_peer_name' => true,
            ],
        ]);

        $response = @file_get_contents($this->endpoint, false, $context);
        $statusCode = 0;
        if (isset($http_response_header) && is_array($http_response_header)) {
            foreach ($http_response_header as $hdr) {
                if (preg_match('#^HTTP/\S+\s+(\d{3})#', $hdr, $m)) {
                    $statusCode = (int)$m[1];
                    break;
                }
            }
        }

        $error = $response === false ? (error_get_last()['message'] ?? 'stream request failed') : '';
        return [$statusCode, $response, $error];
    }

    private function extractError(array $decoded): string
    {
        if (!empty($decoded['errors']) && is_array($decoded['errors'])) {
            $msgs = [];
            foreach ($decoded['errors'] as $err) {
                if (is_array($err) && isset($err['message'])) {
                    $code = isset($err['code']) ? "[{$err['code']}] " : '';
                    $msgs[] = $code . $err['message'];
                }
            }
            if (!empty($msgs)) {
                return implode('; ', $msgs);
            }
        }
        return 'Unknown D1 error';
    }
}

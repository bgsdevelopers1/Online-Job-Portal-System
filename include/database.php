<?php
require_once(LIB_PATH . DS . 'config.php');
require_once(INCLUDES_PATH . DS . 'D1Client.php');

class Database
{
    public string $sql_string = '';
    public array $params = [];
    public int $error_no = 0;
    public string $error_msg = '';
    public D1Client $d1;
    private array $results = [];
    private array $meta = [];
    private bool $hasExecuted = false;

    public function __construct()
    {
        $this->open_connection();
    }

    public function open_connection(): void
    {
        $this->d1 = new D1Client();
    }

    public function setQuery(string $sql = '', array $params = []): bool
    {
        $this->sql_string = $sql;
        $this->params = $params;
        $this->hasExecuted = false;
        return $this->runCurrentQuery();
    }

    public function executeQuery(): bool
    {
        if ($this->hasExecuted) {
            return true;
        }
        return $this->runCurrentQuery();
    }

    public function InsertThis(string $sql = '', array $params = []): bool
    {
        return $this->setQuery($sql, $params);
    }

    private function runCurrentQuery(): bool
    {
        try {
            $res = $this->d1->query($this->sql_string, $this->params);
            $this->results = $res['results'] ?? [];
            $this->meta = $res['meta'] ?? [];
            $this->hasExecuted = true;
            $this->error_no = 0;
            $this->error_msg = '';
            return true;
        } catch (Throwable $e) {
            $this->error_no = 1;
            $this->error_msg = $e->getMessage();
            error_log('D1 Query Error: ' . $e->getMessage());
            $this->results = [];
            $this->meta = [];
            return false;
        }
    }

    public function loadResultList(): array
    {
        return array_map(static fn(array $row): object => (object)$row, $this->results);
    }

    public function loadSingleResultAssoc(): ?array
    {
        return $this->results[0] ?? null;
    }

    public function loadSingleResult(): ?object
    {
        if (!isset($this->results[0])) {
            return null;
        }
        return (object)$this->results[0];
    }

    public function num_rows(): int
    {
        if (!empty($this->results)) {
            return count($this->results);
        }
        return 0;
    }

    public function affected_rows(): int
    {
        return (int)($this->meta['changes'] ?? 0);
    }

    public function insert_id(): int|string|null
    {
        return $this->meta['last_row_id'] ?? null;
    }

    public function getFieldsOnOneTable(string $tbl_name): array
    {
        if (!preg_match('/^[A-Za-z0-9_]+$/', $tbl_name)) {
            return [];
        }
        $rows = $this->d1->fetchAll('PRAGMA table_info(' . $tbl_name . ')');
        $fields = [];
        foreach ($rows as $row) {
            if (isset($row['name'])) {
                $fields[] = $row['name'];
            }
        }
        return $fields;
    }

    public function batch(array $statements): array
    {
        return $this->d1->batch($statements);
    }

    public function ping(): bool
    {
        return $this->d1->ping();
    }

    public function escape_value(mixed $value): mixed
    {
        return $value;
    }

    public function close_connection(): void
    {
        // Stateless HTTP client
    }
}

$mydb = new Database();

<?php
/**
 * Environment loader for local .env and cloud runtime variables (Render / Docker).
 * Never overwrites variables already provided by the server environment.
 * Supports both CF_* and CLOUDFLARE_* variable naming conventions.
 */

if (!function_exists('load_env_file')) {
    function load_env_file(?string $path = null): void
    {
        static $loaded = false;
        if ($loaded) {
            return;
        }
        $loaded = true;

        $envPath = $path ?? dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env';
        if (!is_file($envPath)) {
            return;
        }

        $lines = @file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#')) {
                continue;
            }
            if (str_starts_with($trimmed, 'export ')) {
                $trimmed = trim(substr($trimmed, 7));
            }
            $eqPos = strpos($trimmed, '=');
            if ($eqPos === false) {
                continue;
            }

            $key = trim(substr($trimmed, 0, $eqPos));
            $val = trim(substr($trimmed, $eqPos + 1));

            if ($key === '' || !preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $key)) {
                continue;
            }

            if (strlen($val) >= 2) {
                $first = $val[0];
                $last = $val[strlen($val) - 1];
                if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                    $val = substr($val, 1, -1);
                }
            }

            // Never overwrite existing runtime environment variables (e.g. Render / Docker)
            $existing = getenv($key);
            if ($existing !== false || array_key_exists($key, $_ENV) || array_key_exists($key, $_SERVER)) {
                continue;
            }

            putenv("{$key}={$val}");
            $_ENV[$key] = $val;
            $_SERVER[$key] = $val;
        }
    }
}

if (!function_exists('env_get')) {
    /**
     * Get the first non-empty value from one or more environment variable names.
     *
     * @param string|array $keys
     */
    function env_get(string|array $keys, ?string $default = null): ?string
    {
        load_env_file();
        $candidates = is_array($keys) ? $keys : [$keys];
        foreach ($candidates as $key) {
            $val = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
            if ($val !== false && $val !== null && $val !== '') {
                return (string)$val;
            }
        }
        return $default;
    }
}

load_env_file();

<?php
/**
 * Security utilities: secure proxy-aware session cookies, HTML escaping,
 * CSRF protection, role-based authorization, password verification, and safe uploads.
 */

if (!function_exists('is_https_request')) {
    function is_https_request(): bool
    {
        if (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off') {
            return true;
        }
        if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower((string)$_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https') {
            return true;
        }
        if (isset($_SERVER['HTTP_X_FORWARDED_SSL']) && strtolower((string)$_SERVER['HTTP_X_FORWARDED_SSL']) === 'on') {
            return true;
        }
        if (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443) {
            return true;
        }
        return false;
    }
}

if (!function_exists('init_secure_session')) {
    function init_secure_session(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        if (PHP_SAPI === 'cli') {
            return;
        }

        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');

        session_name('JOBPORTALSESSID');
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'domain'   => '',
            'secure'   => is_https_request(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        session_start();
    }
}

if (!function_exists('e')) {
    function e(mixed $value): string
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        init_secure_session();
        if (empty($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf_token'];
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="_csrf_token" value="' . e(csrf_token()) . '">';
    }
}

if (!function_exists('verify_csrf_token')) {
    function verify_csrf_token(?string $token): bool
    {
        init_secure_session();
        $sessionToken = $_SESSION['_csrf_token'] ?? '';
        if ($sessionToken === '' || $token === null || $token === '') {
            return false;
        }
        return hash_equals($sessionToken, $token);
    }
}

if (!function_exists('is_ajax_request')) {
    function is_ajax_request(): bool
    {
        $xrw = $_SERVER['HTTP_X_REQUESTED_WITH'] ?? '';
        $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
        return strtolower($xrw) === 'xmlhttprequest' || str_contains($accept, 'application/json');
    }
}

if (!function_exists('require_admin')) {
    /**
     * Enforce authenticated admin/staff session and role authorization.
     *
     * @param array<int, string> $allowedRoles
     */
    function require_admin(array $allowedRoles = ['Administrator', 'Staff', 'Employee']): void
    {
        init_secure_session();
        $userId = $_SESSION['ADMIN_USERID'] ?? '';
        $role = $_SESSION['ADMIN_ROLE'] ?? '';

        if ($userId === '' || !in_array($role, $allowedRoles, true)) {
            if (is_ajax_request()) {
                http_response_code(403);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['error' => 'Unauthorized']);
                exit;
            }
            $loginUrl = (defined('web_root') ? web_root : '/') . 'admin/login.php';
            header('Location: ' . $loginUrl);
            exit;
        }
    }
}

if (!function_exists('require_applicant')) {
    function require_applicant(): void
    {
        init_secure_session();
        if (empty($_SESSION['APPLICANTID'])) {
            if (is_ajax_request()) {
                http_response_code(403);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['error' => 'Unauthorized']);
                exit;
            }
            $homeUrl = (defined('web_root') ? web_root : '/') . 'index.php';
            header('Location: ' . $homeUrl);
            exit;
        }
    }
}

if (!function_exists('verify_password_hash')) {
    /**
     * Verify a plaintext password against a bcrypt/Argon2 password_hash() digest.
     * Also supports verifying legacy SHA1 hashes if present and triggers optional rehash callback.
     */
    function verify_password_hash(string $plain, string $storedHash, ?callable $onRehash = null): bool
    {
        if ($plain === '' || $storedHash === '') {
            return false;
        }

        $info = password_get_info($storedHash);
        if (!empty($info['algo'])) {
            $ok = password_verify($plain, $storedHash);
            if ($ok && $onRehash !== null && password_needs_rehash($storedHash, PASSWORD_BCRYPT)) {
                $onRehash(password_hash($plain, PASSWORD_BCRYPT));
            }
            return $ok;
        }

        // Fallback for legacy 40-char hex SHA-1 digests; immediately upgrades to bcrypt on match
        if (preg_match('/^[a-f0-9]{40}$/i', $storedHash)) {
            $ok = hash_equals(strtolower($storedHash), sha1($plain));
            if ($ok && $onRehash !== null) {
                $onRehash(password_hash($plain, PASSWORD_BCRYPT));
            }
            return $ok;
        }

        return false;
    }
}

if (!function_exists('handle_safe_upload')) {
    /**
     * Validate and store an uploaded file safely.
     *
     * @param array $file Entry from $_FILES
     * @param array<int, string> $allowedExts Lowercase extensions without dots
     * @param array<int, string> $allowedMimes Expected MIME types
     * @return array{ok: bool, filename?: string, error?: string}
     */
    function handle_safe_upload(
        array $file,
        string $targetDir,
        array $allowedExts,
        array $allowedMimes,
        int $maxBytes = 5242880
    ): array {
        if (!isset($file['error']) || is_array($file['error'])) {
            return ['ok' => false, 'error' => 'Invalid file upload parameters.'];
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $msg = $file['error'] === UPLOAD_ERR_NO_FILE ? 'No file was uploaded.' : 'File upload failed (code ' . (int)$file['error'] . ').';
            return ['ok' => false, 'error' => $msg];
        }

        if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            return ['ok' => false, 'error' => 'Invalid uploaded file source.'];
        }

        if (($file['size'] ?? 0) <= 0 || $file['size'] > $maxBytes) {
            return ['ok' => false, 'error' => 'File size must be between 1 byte and ' . round($maxBytes / 1048576, 1) . ' MB.'];
        }

        $ext = strtolower(pathinfo((string)($file['name'] ?? ''), PATHINFO_EXTENSION));
        if ($ext === '' || !in_array($ext, $allowedExts, true)) {
            return ['ok' => false, 'error' => 'Unsupported file extension. Allowed: ' . implode(', ', $allowedExts) . '.'];
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        if ($mime === false || !in_array($mime, $allowedMimes, true)) {
            return ['ok' => false, 'error' => 'Invalid file content type (' . ($mime ?: 'unknown') . ').'];
        }

        if (!is_dir($targetDir) && !@mkdir($targetDir, 0775, true)) {
            return ['ok' => false, 'error' => 'Upload directory could not be created.'];
        }

        $safeName = date('YmdHis') . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
        $dest = rtrim($targetDir, '/\\') . DIRECTORY_SEPARATOR . $safeName;

        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            return ['ok' => false, 'error' => 'Failed to store uploaded file.'];
        }

        return ['ok' => true, 'filename' => $safeName];
    }
}

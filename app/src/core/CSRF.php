<?php

class CSRF {
    public static function token(): string
    {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function validate(): void
    {
        $sent = $_POST['csrf_token'] ?? null;
        if (!is_string($sent) || !hash_equals(self::token(), $sent)) {
            http_response_code(403);
            exit('Invalid CSRF token');
        }
    }
}

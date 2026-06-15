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
        if (!isset($_POST['csrf_token']) || !hash_equals(self::token(), $_POST['csrf_token'])) {
            http_response_code(403);
            exit('Invalid CSRF token');
        }
    }
}

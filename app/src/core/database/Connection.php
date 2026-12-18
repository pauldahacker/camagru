<?php

class Connection {

    public static function make() {
        try {
            return new PDO('pgsql:host=db;dbname=' . getenv('DB_NAME'), getenv('DB_USER'), getenv('DB_PASS'));
        }
        catch (PDOException $e) {
            http_response_code(503);
            exit('Service temporarily unavailable. Please try again in a moment.');
        }
    }
}

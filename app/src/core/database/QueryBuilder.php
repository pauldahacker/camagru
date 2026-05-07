<?php

class QueryBuilder {
    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function selectAllUsers() {
        $statement = $this->pdo->prepare("SELECT id, mail, username, password,
        verification_code AS \"verificationCode\",
        is_verified AS \"isVerified\" FROM users");
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_CLASS, 'User');
    }

    public function getUserByUsername($username) {
        $statement = $this->pdo->prepare("SELECT id, mail, username, password,
        verification_code AS \"verificationCode\",
        is_verified AS \"isVerified\" FROM users WHERE username = ?");
        $statement->execute([$username]);
        return $statement->fetchObject('User');
    }

    public function getUserByVerificationCode($code) {
        $statement = $this->pdo->prepare("SELECT id, mail, username, password,
        verification_code AS \"verificationCode\",
        is_verified AS \"isVerified\" FROM users WHERE verification_code = ?");
        $statement->execute([$code]);
        return $statement->fetchObject('User');
    }

    public function markUserVerifiedByCode($code) {
        $statement = $this->pdo->prepare("UPDATE users SET is_verified = TRUE, verification_code = NULL WHERE verification_code = ?");
        $statement->execute([$code]);
        return $statement->rowCount() > 0;
    }

    public function createUsersTable() {
        $statement = $this->pdo->prepare("CREATE TABLE IF NOT EXISTS users (
            id SERIAL PRIMARY KEY,
            mail VARCHAR(255) NOT NULL UNIQUE,
            username VARCHAR(255) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            verification_code VARCHAR(255),
            is_verified BOOLEAN NOT NULL DEFAULT FALSE
        )");
        $statement->execute();
    }

    public function insert($email, $username, $password, $verificationCode) {
        $addstatement = $this->pdo->prepare("INSERT INTO users (mail, username, password, verification_code) VALUES (?, ?, ?, ?)");
        $addstatement->execute([$email, $username, $password, $verificationCode]);
    }

    public function emailExists($email) {
        $statement = $this->pdo->prepare("SELECT COUNT(*) FROM users WHERE mail = ?");
        $statement->execute([$email]);
        return $statement->fetchColumn() > 0;
    }

    public function usernameExists($username) {
        $statement = $this->pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
        $statement->execute([$username]);
        return $statement->fetchColumn() > 0;
    }
}

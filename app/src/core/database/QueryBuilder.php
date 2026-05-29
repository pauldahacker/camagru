<?php

class QueryBuilder {
    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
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

    public function insertUser($email, $username, $password, $verificationCode) {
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

    public function getUsernameByUserId($userId) {
        $statement = $this->pdo->prepare("SELECT username FROM users WHERE id = ?");
        $statement->execute([$userId]);
        return $statement->fetchColumn();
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

    public function updateVerificationCodeByEmail($email, $verificationCode) {
        $statement = $this->pdo->prepare("UPDATE users SET verification_code = ? WHERE mail = ?");
        $statement->execute([$verificationCode, $email]);
        return $statement->rowCount() > 0;
    }

    public function updatePasswordByEmail($email, $password) {
        $statement = $this->pdo->prepare("UPDATE users SET password = ? WHERE mail = ?");
        $statement->execute([$password, $email]);
        return $statement->rowCount() > 0;
    }

    public function createPostsTable() {
        $statement = $this->pdo->prepare("CREATE TABLE IF NOT EXISTS posts (
            id SERIAL PRIMARY KEY,
            user_id INTEGER NOT NULL,
            image_path VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )");
        $statement->execute();
    }

    public function insertPost($userId, $imagePath) {
        $statement = $this->pdo->prepare("INSERT INTO posts (user_id, image_path) VALUES (?, ?)");
        $statement->execute([$userId, $imagePath]);
    }

    public function getAllPosts() {
        $statement = $this->pdo->prepare("SELECT id, user_id AS \"userId\", image_path AS \"imagePath\", created_at AS \"createdAt\" FROM posts ORDER BY created_at DESC");
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_CLASS, 'Post');
    }

    public function countPosts() {
        $statement = $this->pdo->prepare("SELECT COUNT(*) FROM posts");
        $statement->execute();
        return (int) $statement->fetchColumn();
    }

    public function getPostsPage($limit, $offset) {
        $statement = $this->pdo->prepare("SELECT id, user_id AS \"userId\", image_path AS \"imagePath\", created_at AS \"createdAt\" FROM posts ORDER BY created_at DESC LIMIT ? OFFSET ?");
        $statement->bindValue(1, (int) $limit, PDO::PARAM_INT);
        $statement->bindValue(2, (int) $offset, PDO::PARAM_INT);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_CLASS, 'Post');
    }

    public function getPostsByUserId($userId) {
        $statement = $this->pdo->prepare("SELECT id, user_id AS \"userId\", image_path AS \"imagePath\", created_at AS \"createdAt\" FROM posts WHERE user_id = ? ORDER BY created_at DESC");
        $statement->execute([$userId]);
        return $statement->fetchAll(PDO::FETCH_CLASS, 'Post');
    }

    public function getPostById($postId) {
        $statement = $this->pdo->prepare("SELECT id, user_id AS \"userId\", image_path AS \"imagePath\", created_at AS \"createdAt\" FROM posts WHERE id = ?");
        $statement->execute([$postId]);
        return $statement->fetchObject('Post');
    }

}

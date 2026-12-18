<?php

class UserQueryBuilder {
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
            is_verified BOOLEAN NOT NULL DEFAULT FALSE,
            notify_comments BOOLEAN NOT NULL DEFAULT TRUE
        )");
        $statement->execute();
        // Older databases were created without this column
        $this->pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS notify_comments BOOLEAN NOT NULL DEFAULT TRUE");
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
        is_verified AS \"isVerified\", notify_comments AS \"notifyComments\" FROM users");
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_CLASS, 'User');
    }

    public function getUserByUsername($username) {
        $statement = $this->pdo->prepare("SELECT id, mail, username, password,
        verification_code AS \"verificationCode\",
        is_verified AS \"isVerified\", notify_comments AS \"notifyComments\" FROM users WHERE username = ?");
        $statement->execute([$username]);
        return $statement->fetchObject('User');
    }

    public function getUserByVerificationCode($code) {
        $statement = $this->pdo->prepare("SELECT id, mail, username, password,
        verification_code AS \"verificationCode\",
        is_verified AS \"isVerified\", notify_comments AS \"notifyComments\" FROM users WHERE verification_code = ?");
        $statement->execute([$code]);
        return $statement->fetchObject('User');
    }

    public function markUserVerifiedByCode($code) {
        $statement = $this->pdo->prepare("UPDATE users SET is_verified = TRUE, verification_code = NULL WHERE verification_code = ?");
        $statement->execute([$code]);
        return $statement->rowCount() > 0;
    }

    public function markUserUnverifiedById($id) {
        $statement = $this->pdo->prepare("UPDATE users SET is_verified = FALSE WHERE id = ?");
        $statement->execute([$id]);
        return $statement->rowCount() > 0;
    }

    public function updateVerificationCodeById($id, $verificationCode) {
        $statement = $this->pdo->prepare("UPDATE users SET verification_code = ? WHERE id = ?");
        $statement->execute([$verificationCode, $id]);
        return $statement->rowCount() > 0;
    }

    public function updateVerificationCodeByEmail($email, $verificationCode) {
        $statement = $this->pdo->prepare("UPDATE users SET verification_code = ? WHERE mail = ?");
        $statement->execute([$verificationCode, $email]);
        return $statement->rowCount() > 0;
    }

    public function updatePasswordById($id, $password) {
        $statement = $this->pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        $statement->execute([$password, $id]);
        return $statement->rowCount() > 0;
    }

    public function updateUsernameById($id, $username) {
        $statement = $this->pdo->prepare("UPDATE users SET username = ? WHERE id = ?");
        $statement->execute([$username, $id]);
        return $statement->rowCount() > 0;
    }

    public function updateEmailById($id, $email) {
        $statement = $this->pdo->prepare("UPDATE users SET mail = ? WHERE id = ?");
        $statement->execute([$email, $id]);
        return $statement->rowCount() > 0;
    }

    public function updateNotifyCommentsById($id, $notify) {
        $statement = $this->pdo->prepare("UPDATE users SET notify_comments = ? WHERE id = ?");
        $statement->bindValue(1, (bool) $notify, PDO::PARAM_BOOL);
        $statement->bindValue(2, $id, PDO::PARAM_INT);
        $statement->execute();
        return $statement->rowCount() > 0;
    }

    public function getUserById($id) {
        $statement = $this->pdo->prepare("SELECT id, mail, username, password, verification_code AS \"verificationCode\", is_verified AS \"isVerified\", notify_comments AS \"notifyComments\" FROM users WHERE id = ?");
        $statement->execute([$id]);
        return $statement->fetchObject('User');
    }
}
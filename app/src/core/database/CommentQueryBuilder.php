<?php

class CommentQueryBuilder {
    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function createCommentsTable() {
        $statement = $this->pdo->prepare("CREATE TABLE IF NOT EXISTS comments (
            id SERIAL PRIMARY KEY,
            post_id INT NOT NULL,
            user_id INT NOT NULL,
            content TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )");
        $statement->execute();
    }

    public function insertComment($postId, $userId, $content) {
        $statement = $this->pdo->prepare("INSERT INTO comments (post_id, user_id, content) VALUES (?, ?, ?)");
        $statement->execute([$postId, $userId, $content]);
    }
    
    public function getCommentsByPostId($postId) {
        $statement = $this->pdo->prepare("SELECT id, post_id AS \"postId\", user_id AS \"userId\", content, created_at AS \"createdAt\" FROM comments WHERE post_id = ? ORDER BY created_at DESC");
        $statement->execute([$postId]);
        return $statement->fetchAll(PDO::FETCH_CLASS, 'Comment');
    }
}

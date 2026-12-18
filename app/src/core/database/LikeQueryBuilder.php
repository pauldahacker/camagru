<?php

class LikeQueryBuilder {

    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function createLikesTable() {
        $statement = $this->pdo->prepare("CREATE TABLE IF NOT EXISTS likes (
            id SERIAL PRIMARY KEY,
            post_id INTEGER NOT NULL,
            user_id INTEGER NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT likes_unique UNIQUE (post_id, user_id),
            FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        );");
        $statement->execute();
    }

    public function userLiked($postId, $userId) {
        $statement = $this->pdo->prepare("SELECT 1 FROM likes WHERE post_id = ? AND user_id = ? LIMIT 1");
        $statement->execute([$postId, $userId]);
        return $statement->fetchColumn() > 0;
    }

    public function insertLike($postId, $userId) {
        $statement = $this->pdo->prepare("INSERT INTO likes (post_id, user_id) VALUES (?, ?) ON CONFLICT (post_id, user_id) DO NOTHING");
        $statement->execute([$postId, $userId]);
        return $statement->rowCount() > 0;
    }

    public function removeLike($postId, $userId) {
        $statement = $this->pdo->prepare("DELETE FROM likes WHERE post_id = ? AND user_id = ?");
        $statement->execute([$postId, $userId]);
        return $statement->rowCount() > 0;
    }
}

<?php

class PostQueryBuilder {
    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function createPostsTable() {
        $statement = $this->pdo->prepare("CREATE TABLE IF NOT EXISTS posts (
            id SERIAL PRIMARY KEY,
            user_id INTEGER NOT NULL,
            image_path VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            like_count INTEGER DEFAULT 0,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )");
        $statement->execute();
    }

    public function insertPost($userId, $imagePath) {
        $statement = $this->pdo->prepare("INSERT INTO posts (user_id, image_path) VALUES (?, ?)");
        $statement->execute([$userId, $imagePath]);
    }

    public function getAllPosts() {
        $statement = $this->pdo->prepare("SELECT id, user_id AS \"userId\", image_path AS \"imagePath\", created_at AS \"createdAt\", like_count AS \"likeCount\" FROM posts ORDER BY created_at DESC");
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_CLASS, 'Post');
    }

    public function countPosts() {
        $statement = $this->pdo->prepare("SELECT COUNT(*) FROM posts");
        $statement->execute();
        return (int) $statement->fetchColumn();
    }

    public function getPostsPage($limit, $offset) {
        $statement = $this->pdo->prepare("SELECT id, user_id AS \"userId\", image_path AS \"imagePath\", created_at AS \"createdAt\", like_count AS \"likeCount\" FROM posts ORDER BY created_at DESC LIMIT ? OFFSET ?");
        $statement->bindValue(1, (int) $limit, PDO::PARAM_INT);
        $statement->bindValue(2, (int) $offset, PDO::PARAM_INT);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_CLASS, 'Post');
    }

    public function getPostsByUserId($userId) {
        $statement = $this->pdo->prepare("SELECT id, user_id AS \"userId\", image_path AS \"imagePath\", created_at AS \"createdAt\", like_count AS \"likeCount\" FROM posts WHERE user_id = ? ORDER BY created_at DESC");
        $statement->execute([$userId]);
        return $statement->fetchAll(PDO::FETCH_CLASS, 'Post');
    }

    public function getPostById($postId) {
        $statement = $this->pdo->prepare("SELECT id, user_id AS \"userId\", image_path AS \"imagePath\", created_at AS \"createdAt\", like_count AS \"likeCount\" FROM posts WHERE id = ?");
        $statement->execute([$postId]);
        return $statement->fetchObject('Post');
    }

    // Deletes only if the post belongs to $userId; returns true if a row was removed
    public function deletePostByOwner($postId, $userId) {
        $statement = $this->pdo->prepare("DELETE FROM posts WHERE id = ? AND user_id = ?");
        $statement->execute([$postId, $userId]);
        return $statement->rowCount() > 0;
    }

    public function incrementLikeCount($postId) {
        $statement = $this->pdo->prepare("UPDATE posts SET like_count = like_count + 1 WHERE id = ?");
        $statement->execute([$postId]);
    }

    public function decrementLikeCount($postId) {
        $statement = $this->pdo->prepare("UPDATE posts SET like_count = like_count - 1 WHERE id = ?");
        $statement->execute([$postId]);
    }
}

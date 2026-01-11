<?php

class Review_model {
    private $table = 'reviews';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function addReview($data) {
        // Auto-approve for now (or make it pending if you want strict moderation)
        $query = "INSERT INTO " . $this->table . " (user_id, product_id, rating, comment, status) 
                  VALUES (:user_id, :product_id, :rating, :comment, 'approved')";
        $this->db->query($query);
        $this->db->bind('user_id', $data['user_id']);
        $this->db->bind('product_id', $data['product_id']);
        $this->db->bind('rating', $data['rating']);
        $this->db->bind('comment', $data['comment']);
        return $this->db->execute();
    }

    public function getApprovedReviewsByProductId($product_id) {
        $this->db->query("SELECT r.*, u.name as user_name, u.avatar 
                          FROM " . $this->table . " r 
                          JOIN users u ON r.user_id = u.id 
                          WHERE r.product_id = :product_id AND r.status = 'approved' 
                          ORDER BY r.created_at DESC");
        $this->db->bind('product_id', $product_id);
        return $this->db->resultSet();
    }

    public function getAllReviews() {
        $this->db->query("SELECT r.*, u.name as user_name, p.title as product_title 
                          FROM " . $this->table . " r 
                          JOIN users u ON r.user_id = u.id 
                          JOIN products p ON r.product_id = p.id 
                          ORDER BY r.created_at DESC");
        return $this->db->resultSet();
    }

    public function updateStatus($id, $status) {
        $this->db->query("UPDATE " . $this->table . " SET status = :status WHERE id = :id");
        $this->db->bind('status', $status);
        $this->db->bind('id', $id);
        return $this->db->execute();
    }
}

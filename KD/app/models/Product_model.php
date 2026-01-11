<?php

class Product_model {
    private $table = 'products';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAllProducts($filters = []) {
        $sql = "SELECT p.*, c.name as category_name, u.name as seller_name,
                       (SELECT AVG(rating) FROM reviews WHERE product_id = p.id AND status = 'approved') as avg_rating
                FROM " . $this->table . " p 
                JOIN categories c ON p.category_id = c.id
                JOIN users u ON p.user_id = u.id
                WHERE 1=1"; // Base condition

        // Filter: Published only (unless admin)
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
             $sql .= " AND p.published_at <= NOW() AND p.status = 'approved'";
        }

        // Filter: Category
        if (!empty($filters['category'])) {
            $sql .= " AND p.category_id = :category";
        }

        // Filter: Price Range
        if (!empty($filters['min_price'])) {
            $sql .= " AND p.price >= :min_price";
        }
        if (!empty($filters['max_price'])) {
            $sql .= " AND p.price <= :max_price";
        }

        // Filter: Free vs Paid
        if (isset($filters['is_free'])) {
            $sql .= " AND p.is_free = :is_free";
        }

        // Filter: Rating (Having clause needed or subquery filter)
        if (!empty($filters['rating'])) {
            $sql .= " HAVING avg_rating >= :rating";
        }

        // Sort: Popularity (Downloads) or Newest
        if (!empty($filters['sort'])) {
            if ($filters['sort'] == 'popular') {
                $sql .= " ORDER BY p.download_count DESC";
            } elseif ($filters['sort'] == 'rating') {
                $sql .= " ORDER BY avg_rating DESC";
            } else {
                $sql .= " ORDER BY p.created_at DESC";
            }
        } else {
            $sql .= " ORDER BY p.created_at DESC";
        }

        $this->db->query($sql);

        if (!empty($filters['category'])) {
            $this->db->bind('category', $filters['category']);
        }
        if (!empty($filters['min_price'])) {
            $this->db->bind('min_price', $filters['min_price']);
        }
        if (!empty($filters['max_price'])) {
            $this->db->bind('max_price', $filters['max_price']);
        }
        if (isset($filters['is_free'])) {
            $this->db->bind('is_free', $filters['is_free']);
        }
        if (!empty($filters['rating'])) {
            $this->db->bind('rating', $filters['rating']);
        }

        return $this->db->resultSet();
    }

    public function getProductById($id) {
        $this->db->query("SELECT p.*, c.name as category_name, u.name as seller_name,
                          (SELECT AVG(rating) FROM reviews WHERE product_id = p.id AND status = 'approved') as avg_rating,
                          (SELECT COUNT(*) FROM reviews WHERE product_id = p.id AND status = 'approved') as review_count
                          FROM " . $this->table . " p 
                          JOIN categories c ON p.category_id = c.id
                          JOIN users u ON p.user_id = u.id
                          WHERE p.id = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function getCategories() {
        $this->db->query("SELECT * FROM categories");
        return $this->db->resultSet();
    }

    public function addProduct($data) {
        $query = "INSERT INTO " . $this->table . " (user_id, category_id, title, slug, description, price, file_url, image_url, status, is_free, published_at) 
                  VALUES (:user_id, :category_id, :title, :slug, :description, :price, :file_url, :image_url, :status, :is_free, :published_at)";
        $this->db->query($query);
        $this->db->bind('user_id', $data['user_id']);
        $this->db->bind('category_id', $data['category_id']);
        $this->db->bind('title', $data['title']);
        $this->db->bind('slug', $data['slug']);
        $this->db->bind('description', $data['description']);
        $this->db->bind('price', $data['price']);
        $this->db->bind('file_url', $data['file_url']);
        $this->db->bind('image_url', $data['image_url']);
        $this->db->bind('status', $data['status'] ?? 'approved');
        $this->db->bind('is_free', $data['is_free'] ?? 0);
        $this->db->bind('published_at', $data['published_at'] ?? date('Y-m-d H:i:s'));
        return $this->db->execute();
    }

    public function updateProduct($id, $data) {
        $query = "UPDATE " . $this->table . " SET category_id = :category_id, title = :title, slug = :slug, description = :description, price = :price, status = :status";
        
        if (isset($data['image_url'])) {
            $query .= ", image_url = :image_url";
        }
        if (isset($data['file_url'])) {
            $query .= ", file_url = :file_url";
        }
        
        $query .= " WHERE id = :id";

        $this->db->query($query);
        $this->db->bind('id', $id);
        $this->db->bind('category_id', $data['category_id']);
        $this->db->bind('title', $data['title']);
        $this->db->bind('slug', $data['slug']);
        $this->db->bind('description', $data['description']);
        $this->db->bind('price', $data['price']);
        $this->db->bind('status', $data['status']);

        if (isset($data['image_url'])) {
            $this->db->bind('image_url', $data['image_url']);
        }
        if (isset($data['file_url'])) {
            $this->db->bind('file_url', $data['file_url']);
        }

        return $this->db->execute();
    }

    public function deleteProduct($id) {
        $this->db->query("DELETE FROM " . $this->table . " WHERE id = :id");
        $this->db->bind('id', $id);
        return $this->db->execute();
    }

    public function incrementDownloadCount($id) {
        $this->db->query("UPDATE " . $this->table . " SET download_count = download_count + 1 WHERE id = :id");
        $this->db->bind('id', $id);
        return $this->db->execute();
    }
}

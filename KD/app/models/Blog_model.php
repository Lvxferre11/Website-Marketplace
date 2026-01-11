<?php

class Blog_model {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getPosts($filters = []) {
        $sql = "SELECT p.*, c.name as category_name, u.name as author_name 
                FROM blog_posts p 
                LEFT JOIN blog_categories c ON p.category_id = c.id
                JOIN users u ON p.user_id = u.id
                WHERE 1=1";
        
        if (isset($filters['status'])) {
            $sql .= " AND p.status = :status";
        }
        
        if (!empty($filters['search'])) {
            $sql .= " AND (p.title LIKE :search OR p.content LIKE :search)";
        }
        
        if (!empty($filters['category_id'])) {
            $sql .= " AND p.category_id = :category_id";
        }

        $sql .= " ORDER BY p.created_at DESC";

        $this->db->query($sql);

        if (isset($filters['status'])) {
            $this->db->bind('status', $filters['status']);
        }
        if (!empty($filters['search'])) {
            $this->db->bind('search', '%' . $filters['search'] . '%');
        }
        if (!empty($filters['category_id'])) {
            $this->db->bind('category_id', $filters['category_id']);
        }

        return $this->db->resultSet();
    }

    public function getPostBySlug($slug) {
        $this->db->query("SELECT p.*, c.name as category_name, u.name as author_name 
                          FROM blog_posts p 
                          LEFT JOIN blog_categories c ON p.category_id = c.id
                          JOIN users u ON p.user_id = u.id
                          WHERE p.slug = :slug");
        $this->db->bind('slug', $slug);
        return $this->db->single();
    }
    
    public function getCategories() {
        $this->db->query("SELECT * FROM blog_categories");
        return $this->db->resultSet();
    }

    public function addPost($data) {
        $query = "INSERT INTO blog_posts (user_id, category_id, title, slug, excerpt, content, image_url, status, published_at, meta_title, meta_description, meta_keywords) 
                  VALUES (:user_id, :category_id, :title, :slug, :excerpt, :content, :image_url, :status, :published_at, :meta_title, :meta_description, :meta_keywords)";
        $this->db->query($query);
        $this->db->bind('user_id', $data['user_id']);
        $this->db->bind('category_id', $data['category_id']);
        $this->db->bind('title', $data['title']);
        $this->db->bind('slug', $data['slug']);
        $this->db->bind('excerpt', $data['excerpt']);
        $this->db->bind('content', $data['content']);
        $this->db->bind('image_url', $data['image_url']);
        $this->db->bind('status', $data['status']);
        $this->db->bind('published_at', $data['published_at']);
        $this->db->bind('meta_title', $data['meta_title'] ?? $data['title']);
        $this->db->bind('meta_description', $data['meta_description'] ?? substr($data['excerpt'], 0, 160));
        $this->db->bind('meta_keywords', $data['meta_keywords'] ?? '');
        return $this->db->execute();
    }

    public function updatePost($id, $data) {
        $query = "UPDATE blog_posts SET category_id = :category_id, title = :title, slug = :slug, excerpt = :excerpt, content = :content, status = :status, meta_title = :meta_title, meta_description = :meta_description, meta_keywords = :meta_keywords";
        
        if (isset($data['published_at'])) {
            $query .= ", published_at = :published_at";
        }
        if (isset($data['image_url'])) {
            $query .= ", image_url = :image_url";
        }
        
        $query .= " WHERE id = :id";

        $this->db->query($query);
        $this->db->bind('id', $id);
        $this->db->bind('category_id', $data['category_id']);
        $this->db->bind('title', $data['title']);
        $this->db->bind('slug', $data['slug']);
        $this->db->bind('excerpt', $data['excerpt']);
        $this->db->bind('content', $data['content']);
        $this->db->bind('status', $data['status']);
        $this->db->bind('meta_title', $data['meta_title'] ?? $data['title']);
        $this->db->bind('meta_description', $data['meta_description'] ?? substr($data['excerpt'], 0, 160));
        $this->db->bind('meta_keywords', $data['meta_keywords'] ?? '');

        if (isset($data['published_at'])) {
            $this->db->bind('published_at', $data['published_at']);
        }
        if (isset($data['image_url'])) {
            $this->db->bind('image_url', $data['image_url']);
        }

        return $this->db->execute();
    }

    public function deletePost($id) {
        $this->db->query("DELETE FROM blog_posts WHERE id = :id");
        $this->db->bind('id', $id);
        return $this->db->execute();
    }

    public function incrementViewCount($id) {
        $this->db->query("UPDATE blog_posts SET view_count = view_count + 1 WHERE id = :id");
        $this->db->bind('id', $id);
        $this->db->execute();
    }
}

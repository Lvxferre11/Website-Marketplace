<?php

class Order_model {
    private $table = 'orders';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function createOrder($data) {
        try {
            $this->db->beginTransaction();

            // Insert Order
            $query = "INSERT INTO " . $this->table . " (user_id, order_number, total_amount, status, payment_method) VALUES (:user_id, :order_number, :total_amount, 'pending', :payment_method)";
            $this->db->query($query);
            $this->db->bind('user_id', $data['user_id']);
            $this->db->bind('order_number', $data['order_number']);
            $this->db->bind('total_amount', $data['total_amount']);
            $this->db->bind('payment_method', $data['payment_method'] ?? 'bank_transfer');
            
            $this->db->execute();
            $order_id = $this->db->lastInsertId();
            
            // Insert Order Items
            foreach($data['items'] as $item) {
                $this->db->query("INSERT INTO order_items (order_id, product_id, price) VALUES (:order_id, :product_id, :price)");
                $this->db->bind('order_id', $order_id);
                $this->db->bind('product_id', $item['id']);
                $this->db->bind('price', $item['price']);
                $this->db->execute();
            }

            $this->db->commit();
            return $order_id;

        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Error creating order: " . $e->getMessage());
            return false;
        }
    }

    public function getOrdersByUserId($user_id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE user_id = :user_id ORDER BY created_at DESC");
        $this->db->bind('user_id', $user_id);
        return $this->db->resultSet();
    }

    public function getAllOrders($filters = []) {
        $sql = "SELECT o.*, u.name as user_name FROM " . $this->table . " o JOIN users u ON o.user_id = u.id";
        
        // Filter Logic
        $whereClauses = [];
        if (!empty($filters['search'])) {
            $whereClauses[] = "(o.order_number LIKE :search OR u.name LIKE :search)";
        }
        if (!empty($filters['status'])) {
            $whereClauses[] = "o.status = :status";
        }
        if (!empty($filters['date'])) {
            $whereClauses[] = "DATE(o.created_at) = :date";
        }

        if (!empty($whereClauses)) {
            $sql .= " WHERE " . implode(' AND ', $whereClauses);
        }

        $sql .= " ORDER BY o.created_at DESC";

        $this->db->query($sql);

        if (!empty($filters['search'])) {
            $this->db->bind('search', '%' . $filters['search'] . '%');
        }
        if (!empty($filters['status'])) {
            $this->db->bind('status', $filters['status']);
        }
        if (!empty($filters['date'])) {
            $this->db->bind('date', $filters['date']);
        }

        return $this->db->resultSet();
    }

    public function updateStatus($id, $status) {
        $query = "UPDATE " . $this->table . " SET status = :status";
        
        // If paid, generate download token
        if ($status == 'paid') {
            $token = bin2hex(random_bytes(16));
            $query .= ", download_token = :token, payment_status = 'paid'";
        }
        
        $query .= " WHERE id = :id";
        
        $this->db->query($query);
        $this->db->bind('status', $status);
        $this->db->bind('id', $id);
        
        if ($status == 'paid') {
            $this->db->bind('token', $token);
        }

        return $this->db->execute();
    }

    public function getOrderById($id) {
        $this->db->query("SELECT o.*, u.name as user_name, u.email as user_email, u.phone as user_phone 
                          FROM " . $this->table . " o 
                          JOIN users u ON o.user_id = u.id 
                          WHERE o.id = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function getOrderItems($order_id) {
        $this->db->query("SELECT oi.*, p.title, p.file_url, p.id as product_id 
                          FROM order_items oi 
                          JOIN products p ON oi.product_id = p.id 
                          WHERE oi.order_id = :order_id");
        $this->db->bind('order_id', $order_id);
        return $this->db->resultSet();
    }

    public function validateDownload($token, $product_id) {
        // Verify order exists with this token and is paid
        // AND that the order contains this product
        $this->db->query("SELECT p.file_url 
                          FROM " . $this->table . " o 
                          JOIN order_items oi ON o.id = oi.order_id 
                          JOIN products p ON oi.product_id = p.id 
                          WHERE o.download_token = :token 
                          AND o.payment_status = 'paid' 
                          AND oi.product_id = :product_id");
        $this->db->bind('token', $token);
        $this->db->bind('product_id', $product_id);
        return $this->db->single();
    }
}

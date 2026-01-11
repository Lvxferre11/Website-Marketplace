<?php

class User_model {
    private $table = 'users';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function register($data) {
        $query = "INSERT INTO " . $this->table . " (name, email, password, role) VALUES (:name, :email, :password, :role)";
        $this->db->query($query);
        $this->db->bind('name', $data['name']);
        $this->db->bind('email', $data['email']);
        $this->db->bind('password', password_hash($data['password'], PASSWORD_DEFAULT));
        $this->db->bind('role', 'buyer'); // Default role

        if($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function getUserByEmail($email) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE email = :email");
        $this->db->bind('email', $email);
        return $this->db->single();
    }

    public function getUserById($id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE id = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    // --- Password Reset Methods ---

    public function createPasswordReset($email, $token) {
        // Delete existing token
        $this->db->query("DELETE FROM password_resets WHERE email = :email");
        $this->db->bind('email', $email);
        $this->db->execute();

        // Insert new token
        $this->db->query("INSERT INTO password_resets (email, token) VALUES (:email, :token)");
        $this->db->bind('email', $email);
        $this->db->bind('token', $token);
        return $this->db->execute();
    }

    public function verifyToken($email, $token) {
        // Check if token exists and is not older than 15 minutes
        $this->db->query("SELECT * FROM password_resets WHERE email = :email AND token = :token AND created_at >= DATE_SUB(NOW(), INTERVAL 15 MINUTE)");
        $this->db->bind('email', $email);
        $this->db->bind('token', $token);
        return $this->db->single();
    }

    public function resetPassword($email, $newPassword) {
        $this->db->query("UPDATE " . $this->table . " SET password = :password WHERE email = :email");
        $this->db->bind('password', password_hash($newPassword, PASSWORD_DEFAULT));
        $this->db->bind('email', $email);
        
        if($this->db->execute()) {
            // Delete token after successful reset
            $this->db->query("DELETE FROM password_resets WHERE email = :email");
            $this->db->bind('email', $email);
            $this->db->execute();
            return true;
        }
        return false;
    }

    // --- Profile Update Methods ---

    public function updateProfile($id, $data) {
        $query = "UPDATE " . $this->table . " SET name = :name, phone = :phone";
        
        // Add avatar if provided
        if(isset($data['avatar'])) {
            $query .= ", avatar = :avatar";
        }
        
        $query .= " WHERE id = :id";
        
        $this->db->query($query);
        $this->db->bind('name', $data['name']);
        $this->db->bind('phone', $data['phone']);
        $this->db->bind('id', $id);
        
        if(isset($data['avatar'])) {
            $this->db->bind('avatar', $data['avatar']);
        }
        
        return $this->db->execute();
    }
    
    public function updatePassword($id, $newPassword) {
        $this->db->query("UPDATE " . $this->table . " SET password = :password WHERE id = :id");
        $this->db->bind('password', password_hash($newPassword, PASSWORD_DEFAULT));
        $this->db->bind('id', $id);
        return $this->db->execute();
    }
}

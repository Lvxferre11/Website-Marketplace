<?php

class Consultation_model {
    private $table = 'consultations';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function addConsultation($data) {
        $query = "INSERT INTO " . $this->table . " (user_id, name, phone, message) VALUES (:user_id, :name, :phone, :message)";
        $this->db->query($query);
        $this->db->bind('user_id', $data['user_id']);
        $this->db->bind('name', $data['name']);
        $this->db->bind('phone', $data['phone']);
        $this->db->bind('message', $data['message']);
        return $this->db->execute();
    }

    public function getAllConsultations() {
        $this->db->query("SELECT * FROM " . $this->table . " ORDER BY created_at DESC");
        return $this->db->resultSet();
    }

    public function markAsRead($id) {
        $this->db->query("UPDATE " . $this->table . " SET status = 'read' WHERE id = :id");
        $this->db->bind('id', $id);
        return $this->db->execute();
    }
}

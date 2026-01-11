<?php

class Job_model {
    private $table = 'jobs';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAllJobs($active_only = false) {
        $sql = "SELECT * FROM " . $this->table;
        if ($active_only) {
            $sql .= " WHERE is_active = 1";
        }
        $sql .= " ORDER BY created_at DESC";
        $this->db->query($sql);
        return $this->db->resultSet();
    }

    public function getJobById($id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE id = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function addJob($data) {
        $query = "INSERT INTO " . $this->table . " (title, department, location, type, description, requirements, benefits, is_active) 
                  VALUES (:title, :department, :location, :type, :description, :requirements, :benefits, :is_active)";
        $this->db->query($query);
        $this->db->bind('title', $data['title']);
        $this->db->bind('department', $data['department']);
        $this->db->bind('location', $data['location']);
        $this->db->bind('type', $data['type']);
        $this->db->bind('description', $data['description']);
        $this->db->bind('requirements', $data['requirements']);
        $this->db->bind('benefits', $data['benefits']);
        $this->db->bind('is_active', $data['is_active']);
        return $this->db->execute();
    }
    
    public function updateJob($id, $data) {
        $query = "UPDATE " . $this->table . " SET title=:title, department=:department, location=:location, type=:type, 
                  description=:description, requirements=:requirements, benefits=:benefits, is_active=:is_active WHERE id=:id";
        $this->db->query($query);
        $this->db->bind('id', $id);
        $this->db->bind('title', $data['title']);
        $this->db->bind('department', $data['department']);
        $this->db->bind('location', $data['location']);
        $this->db->bind('type', $data['type']);
        $this->db->bind('description', $data['description']);
        $this->db->bind('requirements', $data['requirements']);
        $this->db->bind('benefits', $data['benefits']);
        $this->db->bind('is_active', $data['is_active']);
        return $this->db->execute();
    }

    public function deleteJob($id) {
        $this->db->query("DELETE FROM " . $this->table . " WHERE id = :id");
        $this->db->bind('id', $id);
        return $this->db->execute();
    }

    public function applyJob($data) {
        $query = "INSERT INTO job_applications (job_id, name, email, phone, cv_url) VALUES (:job_id, :name, :email, :phone, :cv_url)";
        $this->db->query($query);
        $this->db->bind('job_id', $data['job_id']);
        $this->db->bind('name', $data['name']);
        $this->db->bind('email', $data['email']);
        $this->db->bind('phone', $data['phone']);
        $this->db->bind('cv_url', $data['cv_url']);
        return $this->db->execute();
    }
}

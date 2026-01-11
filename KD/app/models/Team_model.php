<?php

class Team_model {
    private $table = 'team_members';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAllTeamMembers() {
        $this->db->query("SELECT * FROM " . $this->table);
        return $this->db->resultSet();
    }

    public function addTeamMember($data) {
        $query = "INSERT INTO " . $this->table . " (name, position, photo_url, bio) VALUES (:name, :position, :photo_url, :bio)";
        $this->db->query($query);
        $this->db->bind('name', $data['name']);
        $this->db->bind('position', $data['position']);
        $this->db->bind('photo_url', $data['photo_url']);
        $this->db->bind('bio', $data['bio']);
        return $this->db->execute();
    }

    public function deleteTeamMember($id) {
        $this->db->query("DELETE FROM " . $this->table . " WHERE id = :id");
        $this->db->bind('id', $id);
        return $this->db->execute();
    }
}

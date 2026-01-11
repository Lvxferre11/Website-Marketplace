<?php

class Content_model {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // --- Admin Logs ---
    public function logActivity($userId, $action, $details = '') {
        $this->db->query("INSERT INTO admin_logs (user_id, action, details, ip_address) VALUES (:user_id, :action, :details, :ip)");
        $this->db->bind('user_id', $userId);
        $this->db->bind('action', $action);
        $this->db->bind('details', $details);
        $this->db->bind('ip', $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN');
        $this->db->execute();
    }

    // --- FAQ ---
    public function getFaqs($category = null) {
        $sql = "SELECT * FROM faqs";
        if ($category) {
            $sql .= " WHERE category = :category";
        }
        $sql .= " ORDER BY created_at DESC";
        $this->db->query($sql);
        if ($category) {
            $this->db->bind('category', $category);
        }
        return $this->db->resultSet();
    }

    public function getFaqById($id) {
        $this->db->query("SELECT * FROM faqs WHERE id = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function addFaq($data) {
        $this->db->query("INSERT INTO faqs (question, answer, category) VALUES (:question, :answer, :category)");
        $this->db->bind('question', $data['question']);
        $this->db->bind('answer', $data['answer']);
        $this->db->bind('category', $data['category']);
        return $this->db->execute();
    }

    public function updateFaq($id, $data) {
        $this->db->query("UPDATE faqs SET question = :question, answer = :answer, category = :category WHERE id = :id");
        $this->db->bind('question', $data['question']);
        $this->db->bind('answer', $data['answer']);
        $this->db->bind('category', $data['category']);
        $this->db->bind('id', $id);
        return $this->db->execute();
    }

    public function deleteFaq($id) {
        $this->db->query("DELETE FROM faqs WHERE id = :id");
        $this->db->bind('id', $id);
        return $this->db->execute();
    }

    // --- Contact Info ---
    public function getContactInfo() {
        $this->db->query("SELECT * FROM company_contact LIMIT 1");
        return $this->db->single();
    }

    public function updateContactInfo($data) {
        $this->db->query("UPDATE company_contact SET address = :address, phone = :phone, email = :email, operating_hours = :operating_hours, map_embed_code = :map WHERE id = :id");
        $this->db->bind('address', $data['address']);
        $this->db->bind('phone', $data['phone']);
        $this->db->bind('email', $data['email']);
        $this->db->bind('operating_hours', $data['operating_hours']);
        $this->db->bind('map', $data['map_embed_code']);
        $this->db->bind('id', $data['id']);
        return $this->db->execute();
    }

    // --- Static Pages (Terms & Refund) ---
    public function getPageByKey($key) {
        $this->db->query("SELECT * FROM static_pages WHERE page_key = :key");
        $this->db->bind('key', $key);
        return $this->db->single();
    }

    public function updatePage($key, $content, $is_published) {
        // First, verify current content to save version if changed
        $currentPage = $this->getPageByKey($key);
        if ($currentPage && $currentPage->content !== $content) {
            $this->db->query("INSERT INTO page_versions (page_id, content) VALUES (:page_id, :content)");
            $this->db->bind('page_id', $currentPage->id);
            $this->db->bind('content', $currentPage->content);
            $this->db->execute();
        }

        $this->db->query("UPDATE static_pages SET content = :content, is_published = :is_published WHERE page_key = :key");
        $this->db->bind('content', $content);
        $this->db->bind('is_published', $is_published);
        $this->db->bind('key', $key);
        return $this->db->execute();
    }

    public function getPageVersions($page_id) {
        $this->db->query("SELECT * FROM page_versions WHERE page_id = :page_id ORDER BY created_at DESC");
        $this->db->bind('page_id', $page_id);
        return $this->db->resultSet();
    }

    // --- Payment Licenses ---
    public function getLicenses() {
        $this->db->query("SELECT * FROM payment_licenses ORDER BY created_at DESC");
        return $this->db->resultSet();
    }

    public function addLicense($data) {
        $this->db->query("INSERT INTO payment_licenses (provider_name, license_number, valid_until, status) VALUES (:provider, :number, :valid, :status)");
        $this->db->bind('provider', $data['provider_name']);
        $this->db->bind('number', $data['license_number']);
        $this->db->bind('valid', $data['valid_until']);
        $this->db->bind('status', $data['status']);
        return $this->db->execute();
    }

    public function verifyLicense($id) {
        // Logic simulasi verifikasi
        // Di sini kita hanya update status menjadi 'active' jika belum expired
        $license = $this->getLicenseById($id);
        if ($license) {
            $today = date('Y-m-d');
            $status = ($license->valid_until >= $today) ? 'active' : 'expired';
            
            $this->db->query("UPDATE payment_licenses SET status = :status WHERE id = :id");
            $this->db->bind('status', $status);
            $this->db->bind('id', $id);
            return $this->db->execute();
        }
        return false;
    }
    
    public function getLicenseById($id) {
        $this->db->query("SELECT * FROM payment_licenses WHERE id = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function deleteLicense($id) {
        $this->db->query("DELETE FROM payment_licenses WHERE id = :id");
        $this->db->bind('id', $id);
        return $this->db->execute();
    }

    // --- Refund Settings ---
    public function getRefundSettings() {
        $this->db->query("SELECT * FROM refund_settings LIMIT 1");
        return $this->db->single();
    }

    public function updateRefundSettings($data) {
        $this->db->query("UPDATE refund_settings SET refund_period_days = :days, conditions = :conditions, email_template = :template WHERE id = :id");
        $this->db->bind('days', $data['refund_period_days']);
        $this->db->bind('conditions', $data['conditions']);
        $this->db->bind('template', $data['email_template']);
        $this->db->bind('id', $data['id']);
        return $this->db->execute();
    }
}

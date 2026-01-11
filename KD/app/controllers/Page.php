<?php

class Page extends Controller {
    public function faq() {
        $data['title'] = 'FAQ - King Desain';
        $contentModel = $this->model('Content_model');
        $data['faqs'] = $contentModel->getFaqs();
        
        $this->view('templates/header', $data);
        $this->view('page/faq', $data);
        $this->view('templates/footer');
    }

    public function contact() {
        $data['title'] = 'Kontak Kami - King Desain';
        $contentModel = $this->model('Content_model');
        $data['contact'] = $contentModel->getContactInfo();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $consultationModel = $this->model('Consultation_model');
            $consultationData = [
                'user_id' => $_SESSION['user_id'] ?? null,
                'name' => $_POST['name'],
                'phone' => $_POST['phone'],
                'message' => $_POST['message']
            ];
            
            if ($consultationModel->addConsultation($consultationData)) {
                $data['success'] = 'Pesan Anda telah terkirim. Kami akan menghubungi Anda segera.';
            } else {
                $data['error'] = 'Gagal mengirim pesan.';
            }
        }

        $this->view('templates/header', $data);
        $this->view('page/contact', $data);
        $this->view('templates/footer');
    }

    public function terms() {
        $data['title'] = 'Syarat & Ketentuan - King Desain';
        $contentModel = $this->model('Content_model');
        $data['page'] = $contentModel->getPageByKey('terms');
        
        $this->view('templates/header', $data);
        $this->view('page/terms', $data);
        $this->view('templates/footer');
    }

    public function about() {
        $data['title'] = 'Tentang Kami - King Desain';
        $teamModel = $this->model('Team_model');
        $data['team'] = $teamModel->getAllTeamMembers();
        
        $this->view('templates/header', $data);
        $this->view('page/about', $data);
        $this->view('templates/footer');
    }
}

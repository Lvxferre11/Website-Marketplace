<?php

class Editor extends Controller {
    public function index($id = null) {
        if (!$id) {
            header('Location: ' . BASEURL . '/product');
            exit;
        }

        $productModel = $this->model('Product_model');
        $data['product'] = $productModel->getProductById($id);

        if (!$data['product']) {
            header('Location: ' . BASEURL . '/product');
            exit;
        }

        $data['title'] = 'Editor Desain - ' . $data['product']->title;
        
        $this->view('templates/header', $data);
        $this->view('editor/index', $data);
        // We might not need the standard footer for the editor to maximize space, but keeping it for consistency
        $this->view('templates/footer');
    }

    public function save_draft() {
        // Implement save draft logic here (AJAX)
        // For now just return success
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            echo json_encode(['status' => 'success', 'message' => 'Draft saved (simulation)']);
        }
    }
}

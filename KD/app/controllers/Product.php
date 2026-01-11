<?php

class Product extends Controller {
    public function index() {
        $data['title'] = 'Katalog Produk - King Desain';
        $productModel = $this->model('Product_model');
        
        // Handling Filters
        $filters = [
            'category' => $_GET['category'] ?? '',
            'min_price' => $_GET['min_price'] ?? '',
            'max_price' => $_GET['max_price'] ?? '',
            'rating' => $_GET['rating'] ?? '',
            'sort' => $_GET['sort'] ?? ''
        ];

        $data['products'] = $productModel->getAllProducts($filters);
        $data['categories'] = $productModel->getCategories();
        $data['filters'] = $filters;

        $this->view('templates/header', $data);
        $this->view('product/index', $data);
        $this->view('templates/footer');
    }

    public function detail($id) {
        $productModel = $this->model('Product_model');
        $reviewModel = $this->model('Review_model');

        $data['product'] = $productModel->getProductById($id);
        
        if(!$data['product']) {
            header('Location: ' . BASEURL . '/product');
            exit;
        }

        // Handle Review Submission
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_review'])) {
            if (!isset($_SESSION['user_id'])) {
                header('Location: ' . BASEURL . '/auth/login');
                exit;
            }

            $reviewData = [
                'user_id' => $_SESSION['user_id'],
                'product_id' => $id,
                'rating' => $_POST['rating'],
                'comment' => htmlspecialchars($_POST['comment'])
            ];

            if ($reviewModel->addReview($reviewData)) {
                $data['success'] = 'Ulasan berhasil dikirim.';
            } else {
                $data['error'] = 'Gagal mengirim ulasan.';
            }
        }

        $data['reviews'] = $reviewModel->getApprovedReviewsByProductId($id);
        $data['title'] = $data['product']->title . ' - King Desain';

        $this->view('templates/header', $data);
        $this->view('product/detail', $data);
        $this->view('templates/footer');
    }

    public function free() {
        $data['title'] = 'Konten Gratis - King Desain';
        $productModel = $this->model('Product_model');
        
        $filters = ['is_free' => 1];
        $data['products'] = $productModel->getAllProducts($filters);
        $data['categories'] = $productModel->getCategories();

        $this->view('templates/header', $data);
        $this->view('product/free', $data);
        $this->view('templates/footer');
    }
}

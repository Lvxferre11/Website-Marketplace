<?php

class Dashboard extends Controller {
    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/auth/login');
            exit;
        }
    }

    public function index() {
        $data['title'] = 'Dashboard Saya - King Desain';
        $orderModel = $this->model('Order_model');
        $data['orders'] = $orderModel->getOrdersByUserId($_SESSION['user_id']);

        $this->view('templates/header', $data);
        $this->view('dashboard/index', $data);
        $this->view('templates/footer');
    }

    public function checkout() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $orderModel = $this->model('Order_model');
            
            $data = [
                'user_id' => $_SESSION['user_id'],
                'order_number' => 'ORD-' . time() . '-' . rand(100, 999),
                'total_amount' => $_POST['price'],
                'items' => [
                    [
                        'id' => $_POST['product_id'],
                        'price' => $_POST['price']
                    ]
                ]
            ];

            if ($orderModel->createOrder($data)) {
                // Flash message could be added here
                header('Location: ' . BASEURL . '/dashboard');
                exit;
            } else {
                echo "Gagal membuat pesanan.";
            }
        }
    }
}

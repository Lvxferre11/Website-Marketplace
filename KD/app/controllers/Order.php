<?php

class Order extends Controller {
    public function __construct() {
        // Allow access to download_free without login
        $allowed_methods = ['download_free'];
        $current_method = isset($_GET['url']) ? explode('/', $_GET['url'])[1] : '';
        
        if (!in_array($current_method, $allowed_methods)) {
            if (!isset($_SESSION['user_id'])) {
                header('Location: ' . BASEURL . '/auth/login');
                exit;
            }
        }
    }

    public function download_free($id) {
        $productModel = $this->model('Product_model');
        $product = $productModel->getProductById($id);

        if ($product && $product->is_free) {
            $file = '../public/uploads/' . $product->file_url;
            
            if (file_exists($file)) {
                // Increment download count
                $productModel->incrementDownloadCount($id);

                header('Content-Description: File Transfer');
                header('Content-Type: application/octet-stream');
                header('Content-Disposition: attachment; filename="'.basename($file).'"');
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                header('Pragma: public');
                header('Content-Length: ' . filesize($file));
                readfile($file);
                exit;
            } else {
                echo "File fisik tidak ditemukan di server.";
            }
        } else {
            echo "Produk ini tidak gratis atau tidak ditemukan.";
        }
    }

    public function checkout() {
        // Simplified checkout: assume getting product_id from query or session cart
        // For this task, let's assume we are buying a product directly or from a cart stored in session
        
        $data['title'] = 'Checkout - King Desain';
        
        // Mock Cart Data (In real app, fetch from Session/DB)
        if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
            $productModel = $this->model('Product_model');
            $cartItems = [];
            $total = 0;
            foreach ($_SESSION['cart'] as $pid => $qty) {
                $product = $productModel->getProductById($pid);
                if ($product) {
                    $product->qty = $qty;
                    $cartItems[] = $product;
                    $total += $product->price * $qty;
                }
            }
            $data['items'] = $cartItems;
            $data['total'] = $total;
        } else {
            // Redirect if cart empty
            header('Location: ' . BASEURL . '/product');
            exit;
        }

        $this->view('templates/header', $data);
        $this->view('order/checkout', $data);
        $this->view('templates/footer');
    }

    public function place_order() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $orderModel = $this->model('Order_model');
            
            // Re-calculate total from session to prevent tampering
            $productModel = $this->model('Product_model');
            $items = [];
            $total = 0;
            
            if (isset($_SESSION['cart'])) {
                foreach ($_SESSION['cart'] as $pid => $qty) {
                    $product = $productModel->getProductById($pid);
                    if ($product) {
                        $items[] = [
                            'id' => $product->id,
                            'price' => $product->price
                        ];
                        $total += $product->price * $qty;
                    }
                }
            }

            if (empty($items)) {
                header('Location: ' . BASEURL . '/product');
                exit;
            }

            $orderData = [
                'user_id' => $_SESSION['user_id'],
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'total_amount' => $total,
                'payment_method' => 'dana', // Defaulting to DANA as per requirement
                'items' => $items
            ];

            $order_id = $orderModel->createOrder($orderData);

            if ($order_id) {
                // Clear cart
                unset($_SESSION['cart']);
                header('Location: ' . BASEURL . '/order/payment/' . $order_id);
                exit;
            }
        }
        header('Location: ' . BASEURL . '/order/checkout');
    }

    public function payment($order_id) {
        $data['title'] = 'Pembayaran DANA - King Desain';
        $orderModel = $this->model('Order_model');
        $data['order'] = $orderModel->getOrderById($order_id);

        if (!$data['order'] || $data['order']->user_id != $_SESSION['user_id']) {
            header('Location: ' . BASEURL);
            exit;
        }

        if ($data['order']->status == 'paid') {
            header('Location: ' . BASEURL . '/order/success/' . $order_id);
            exit;
        }

        $this->view('templates/header', $data);
        $this->view('order/payment', $data);
        $this->view('templates/footer');
    }

    public function verify_payment($order_id) {
        // Simulation of DANA Callback / Auto Verification
        $orderModel = $this->model('Order_model');
        $order = $orderModel->getOrderById($order_id);

        if ($order && $order->user_id == $_SESSION['user_id']) {
            // Simulate successful payment verification
            $orderModel->updateStatus($order_id, 'paid');
            
            // Log for admin
            $contentModel = $this->model('Content_model');
            $contentModel->logActivity($_SESSION['user_id'], 'PAYMENT_VERIFIED', "Auto-verified DANA payment for Order #$order_id");

            header('Location: ' . BASEURL . '/order/success/' . $order_id);
            exit;
        }
        header('Location: ' . BASEURL);
    }

    public function success($order_id) {
        $data['title'] = 'Pembayaran Berhasil - King Desain';
        $orderModel = $this->model('Order_model');
        $data['order'] = $orderModel->getOrderById($order_id);
        $data['items'] = $orderModel->getOrderItems($order_id);

        if (!$data['order'] || $data['order']->user_id != $_SESSION['user_id'] || $data['order']->status != 'paid') {
            header('Location: ' . BASEURL);
            exit;
        }

        $this->view('templates/header', $data);
        $this->view('order/success', $data);
        $this->view('templates/footer');
    }

    public function download($token, $product_id = null) {
        if (!$token || !$product_id) {
             echo "Link tidak valid.";
             return;
        }

        $orderModel = $this->model('Order_model');
        $product = $orderModel->validateDownload($token, $product_id);

        if ($product) {
            $file = '../public/uploads/' . $product->file_url;
            
            if (file_exists($file)) {
                header('Content-Description: File Transfer');
                header('Content-Type: application/octet-stream');
                header('Content-Disposition: attachment; filename="'.basename($file).'"');
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                header('Pragma: public');
                header('Content-Length: ' . filesize($file));
                readfile($file);
                exit;
            } else {
                echo "File fisik tidak ditemukan di server.";
            }
        } else {
            echo "Akses ditolak atau link kadaluarsa.";
        }
    }
    
    // Add to cart method (helper)
    public function add_to_cart($id) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]++;
        } else {
            $_SESSION['cart'][$id] = 1;
        }
        
        header('Location: ' . BASEURL . '/order/cart');
    }

    public function cart() {
        $data['title'] = 'Keranjang Belanja - King Desain';
        $productModel = $this->model('Product_model');
        
        $cartItems = [];
        $total = 0;
        
        if (isset($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $pid => $qty) {
                $product = $productModel->getProductById($pid);
                if ($product) {
                    $product->qty = $qty;
                    $cartItems[] = $product;
                    $total += $product->price * $qty;
                }
            }
        }
        
        $data['items'] = $cartItems;
        $data['total'] = $total;

        $this->view('templates/header', $data);
        $this->view('order/cart', $data);
        $this->view('templates/footer');
    }

    public function update_cart() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['product_id'];
            $qty = $_POST['qty'];
            
            if ($qty > 0) {
                $_SESSION['cart'][$id] = $qty;
            } else {
                unset($_SESSION['cart'][$id]);
            }
        }
        header('Location: ' . BASEURL . '/order/cart');
    }
    
    public function remove_cart($id) {
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        header('Location: ' . BASEURL . '/order/cart');
    }
}

<?php

class User extends Controller {
    public function __construct() {
        // Ensure user is logged in
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/auth/login');
            exit;
        }
    }

    public function index() {
        $this->settings();
    }

    public function orders() {
        $data['title'] = 'Riwayat Pesanan - King Desain';
        $orderModel = $this->model('Order_model');
        $data['orders'] = $orderModel->getOrdersByUserId($_SESSION['user_id']);

        $this->view('templates/header', $data);
        $this->view('user/orders', $data);
        $this->view('templates/footer');
    }

    public function settings() {
        $data = ['title' => 'Pengaturan Akun - King Desain'];
        $userModel = $this->model('User_model');
        $user = $userModel->getUserById($_SESSION['user_id']);
        
        $data['user'] = $user;

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (isset($_POST['update_profile'])) {
                $updateData = [
                    'name' => $_POST['name'],
                    'phone' => $_POST['phone']
                ];
                
                // Handle File Upload
                $uploadSuccess = true;
                if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
                    $fileName = $_FILES['avatar']['name'];
                    $fileSize = $_FILES['avatar']['size'];
                    $fileTmp = $_FILES['avatar']['tmp_name'];
                    
                    $allowedTypes = ['jpg', 'jpeg', 'png'];
                    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                    
                    if (!in_array($fileExt, $allowedTypes)) {
                        $data['error'] = 'Format file tidak didukung. Gunakan JPG, JPEG, atau PNG.';
                        $uploadSuccess = false;
                    } elseif ($fileSize > 2097152) { // 2MB
                        $data['error'] = 'Ukuran file terlalu besar. Maksimal 2MB.';
                        $uploadSuccess = false;
                    } else {
                        $newFileName = uniqid() . '.' . $fileExt;
                        $uploadDir = 'img/avatars/';
                        $destination = dirname(dirname(dirname(__DIR__))) . '/htdocs/KD/public/' . $uploadDir . $newFileName;
                        
                        // Fallback if path detection fails, try hardcoded for this environment
                        if (!file_exists(dirname($destination))) {
                             $destination = 'd:/xampp/htdocs/KD/public/' . $uploadDir . $newFileName;
                        }

                        if (move_uploaded_file($fileTmp, $destination)) {
                            $updateData['avatar'] = $uploadDir . $newFileName;
                        } else {
                            $data['error'] = 'Gagal mengunggah gambar ke server.';
                            $uploadSuccess = false;
                        }
                    }
                }

                if ($uploadSuccess && $userModel->updateProfile($_SESSION['user_id'], $updateData)) {
                    $_SESSION['user_name'] = $_POST['name']; // Update session name
                    
                    // Update session avatar if uploaded
                    if (isset($updateData['avatar'])) {
                        $_SESSION['user_avatar'] = $updateData['avatar'];
                    }

                    $data['success'] = 'Profil berhasil diperbarui.';
                    // Refresh user data
                    $data['user'] = $userModel->getUserById($_SESSION['user_id']);
                } elseif ($uploadSuccess) {
                    $data['error'] = 'Gagal memperbarui profil.';
                }
            } elseif (isset($_POST['change_password'])) {
                $current_password = $_POST['current_password'];
                $new_password = $_POST['new_password'];
                $confirm_password = $_POST['confirm_password'];

                if (password_verify($current_password, $user->password)) {
                    if ($new_password === $confirm_password) {
                        if (strlen($new_password) >= 6) {
                            if ($userModel->updatePassword($_SESSION['user_id'], $new_password)) {
                                $data['success_password'] = 'Password berhasil diubah.';
                            } else {
                                $data['error_password'] = 'Gagal mengubah password.';
                            }
                        } else {
                            $data['error_password'] = 'Password baru minimal 6 karakter.';
                        }
                    } else {
                        $data['error_password'] = 'Konfirmasi password tidak cocok.';
                    }
                } else {
                    $data['error_password'] = 'Password saat ini salah.';
                }
            }
        }

        $this->view('templates/header', $data);
        $this->view('user/settings', $data);
        $this->view('templates/footer');
    }
}

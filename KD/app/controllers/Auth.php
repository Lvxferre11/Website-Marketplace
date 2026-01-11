<?php

class Auth extends Controller {
    public function index() {
        $this->login();
    }

    public function login() {
        $data = ['title' => 'Login - King Desain'];
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $userModel = $this->model('User_model');
            $user = $userModel->getUserByEmail($_POST['email']);

            if ($user) {
                if (password_verify($_POST['password'], $user->password)) {
                    $_SESSION['user_id'] = $user->id;
                    $_SESSION['user_name'] = $user->name;
                    $_SESSION['user_role'] = $user->role;
                    $_SESSION['user_avatar'] = $user->avatar;
                    header('Location: ' . BASEURL);
                    exit;
                } else {
                    $data['error'] = 'Password salah.';
                }
            } else {
                $data['error'] = 'Email tidak ditemukan.';
            }
        }

        $this->view('templates/header', $data);
        $this->view('auth/login', $data);
        $this->view('templates/footer');
    }

    public function register() {
        $data = ['title' => 'Register - King Desain'];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $userModel = $this->model('User_model');
            
            // Basic validation
            if ($_POST['password'] !== $_POST['confirm_password']) {
                $data['error'] = 'Password tidak cocok.';
            } else {
                $registerData = [
                    'name' => $_POST['name'],
                    'email' => $_POST['email'],
                    'password' => $_POST['password']
                ];

                if ($userModel->register($registerData)) {
                    header('Location: ' . BASEURL . '/auth/login');
                    exit;
                } else {
                    $data['error'] = 'Gagal mendaftar. Email mungkin sudah terdaftar.';
                }
            }
        }

        $this->view('templates/header', $data);
        $this->view('auth/register', $data);
        $this->view('templates/footer');
    }

    public function logout() {
        session_destroy();
        header('Location: ' . BASEURL . '/auth/login');
        exit;
    }

    // --- Forgot Password Flow ---

    public function forgot_password() {
        $data = ['title' => 'Lupa Password - King Desain'];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $_POST['email'];
            $userModel = $this->model('User_model');
            
            if ($userModel->getUserByEmail($email)) {
                // Generate 6 digit code
                $token = rand(100000, 999999);
                
                if ($userModel->createPasswordReset($email, $token)) {
                    // Simulation of sending email
                    // In production, use PHPMailer or similar
                    // mail($email, "Kode Verifikasi Reset Password", "Kode Anda: $token");
                    
                    $_SESSION['reset_email'] = $email;
                    $_SESSION['flash_message'] = "Kode verifikasi telah dikirim ke $email (Simulasi: Kode Anda adalah $token)";
                    header('Location: ' . BASEURL . '/auth/verify_code');
                    exit;
                } else {
                    $data['error'] = 'Terjadi kesalahan sistem.';
                }
            } else {
                // Security: Don't reveal if email exists or not, but for UX we might say "If email exists..."
                // For this task, let's be explicit for easier testing
                $data['error'] = 'Email tidak terdaftar.';
            }
        }

        $this->view('templates/header', $data);
        $this->view('auth/forgot_password', $data);
        $this->view('templates/footer');
    }

    public function verify_code() {
        if (!isset($_SESSION['reset_email'])) {
            header('Location: ' . BASEURL . '/auth/forgot_password');
            exit;
        }

        $data = ['title' => 'Verifikasi Kode - King Desain'];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $code = $_POST['code'];
            $email = $_SESSION['reset_email'];
            $userModel = $this->model('User_model');

            if ($userModel->verifyToken($email, $code)) {
                $_SESSION['reset_token_verified'] = true;
                header('Location: ' . BASEURL . '/auth/reset_password');
                exit;
            } else {
                $data['error'] = 'Kode verifikasi salah atau kadaluarsa.';
            }
        }

        $this->view('templates/header', $data);
        $this->view('auth/verify_code', $data);
        $this->view('templates/footer');
    }

    public function reset_password() {
        if (!isset($_SESSION['reset_email']) || !isset($_SESSION['reset_token_verified'])) {
            header('Location: ' . BASEURL . '/auth/forgot_password');
            exit;
        }

        $data = ['title' => 'Reset Password - King Desain'];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];

            if ($password !== $confirm_password) {
                $data['error'] = 'Password tidak cocok.';
            } elseif (strlen($password) < 6) {
                $data['error'] = 'Password minimal 6 karakter.';
            } else {
                $userModel = $this->model('User_model');
                if ($userModel->resetPassword($_SESSION['reset_email'], $password)) {
                    // Clear session
                    unset($_SESSION['reset_email']);
                    unset($_SESSION['reset_token_verified']);
                    
                    $_SESSION['flash_message'] = 'Password berhasil diubah. Silakan login.';
                    header('Location: ' . BASEURL . '/auth/login');
                    exit;
                } else {
                    $data['error'] = 'Gagal mereset password.';
                }
            }
        }

        $this->view('templates/header', $data);
        $this->view('auth/reset_password', $data);
        $this->view('templates/footer');
    }
}

<?php

class Admin extends Controller {
    public function __construct() {
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
            header('Location: ' . BASEURL . '/auth/login');
            exit;
        }
    }

    public function index() {
        $data['title'] = 'Admin Dashboard - King Desain';
        $productModel = $this->model('Product_model');
        $orderModel = $this->model('Order_model');
        
        $data['products'] = $productModel->getAllProducts();
        $data['orders'] = $orderModel->getAllOrders();

        $this->view('templates/header', $data);
        $this->view('admin/index', $data);
        $this->view('templates/footer');
    }

    public function reviews() {
        $data['title'] = 'Moderasi Ulasan - King Desain';
        $reviewModel = $this->model('Review_model');
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['review_id'];
            $status = $_POST['status'];
            $reviewModel->updateStatus($id, $status);
            
            // Log activity
            $contentModel = $this->model('Content_model');
            $contentModel->logActivity($_SESSION['user_id'], 'MODERATE_REVIEW', "Review ID $id status updated to $status");
            
            header('Location: ' . BASEURL . '/admin/reviews');
            exit;
        }

        $data['reviews'] = $reviewModel->getAllReviews();

        $this->view('templates/header', $data);
        $this->view('admin/reviews', $data);
        $this->view('templates/footer');
    }

    // --- Order Management ---
    public function orders() {
        try {
            $orderModel = $this->model('Order_model');
            
            // Filter parameters with basic sanitization
            $filters = [
                'search' => isset($_GET['search']) ? trim(htmlspecialchars($_GET['search'])) : '',
                'status' => isset($_GET['status']) ? trim(htmlspecialchars($_GET['status'])) : '',
                'date' => isset($_GET['date']) ? trim(htmlspecialchars($_GET['date'])) : ''
            ];

            $data['orders'] = $orderModel->getAllOrders($filters);
            $data['filters'] = $filters;

            $this->view('templates/header', $data);
            $this->view('admin/orders', $data);
            $this->view('templates/footer');
        } catch (Exception $e) {
            // Log error
            error_log("Error in Admin::orders: " . $e->getMessage());
            // Show user friendly error (maybe redirect or show error view)
            $data['title'] = 'Error - King Desain';
            $data['error'] = 'Terjadi kesalahan saat memuat data pesanan.';
            $this->view('templates/header', $data);
            $this->view('admin/error', $data); // Assuming error view or just show in index
            $this->view('templates/footer');
        }
    }

    public function update_order_status($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $status = $_POST['status'];
            $orderModel = $this->model('Order_model');
            $orderModel->updateStatus($id, $status);
            
            // Log activity
            $contentModel = $this->model('Content_model');
            $contentModel->logActivity($_SESSION['user_id'], 'UPDATE_ORDER', "Updated Order #$id to $status");

            // Redirect back to order detail if referer was order_detail
            if (isset($_SERVER['HTTP_REFERER']) && strpos($_SERVER['HTTP_REFERER'], 'order_detail') !== false) {
                 header('Location: ' . BASEURL . '/admin/order_detail/' . $id);
                 exit;
            }
        }
        header('Location: ' . BASEURL . '/admin/orders');
        exit;
    }

    public function order_detail($id) {
        $data['title'] = 'Detail Pesanan - King Desain';
        $orderModel = $this->model('Order_model');
        $data['order'] = $orderModel->getOrderById($id);
        $data['items'] = $orderModel->getOrderItems($id);

        if (!$data['order']) {
            header('Location: ' . BASEURL . '/admin/orders');
            exit;
        }

        $this->view('templates/header', $data);
        $this->view('admin/order_detail', $data);
        $this->view('templates/footer');
    }

    // --- Consultation Management ---
    public function consultations() {
        $data['title'] = 'Konsultasi Masuk - King Desain';
        $consultationModel = $this->model('Consultation_model');
        $data['consultations'] = $consultationModel->getAllConsultations();

        $this->view('templates/header', $data);
        $this->view('admin/consultations', $data);
        $this->view('templates/footer');
    }

    public function mark_consultation_read($id) {
        $consultationModel = $this->model('Consultation_model');
        $consultationModel->markAsRead($id);
        header('Location: ' . BASEURL . '/admin/consultations');
        exit;
    }

    // --- Product Management (Existing) ---
    public function add_product() {
        $data['title'] = 'Tambah Produk - King Desain';
        $productModel = $this->model('Product_model');
        $data['categories'] = $productModel->getCategories();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // File Upload Logic
            $target_dir = "../public/uploads/";
            
            // Ensure upload directory exists
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }

            // Image Upload
            $image_name = time() . '_' . basename($_FILES["image"]["name"]);
            $target_file_image = $target_dir . $image_name;
            move_uploaded_file($_FILES["image"]["tmp_name"], $target_file_image);

            // File Product Upload
            $file_name = time() . '_' . basename($_FILES["file_product"]["name"]);
            $target_file_product = $target_dir . $file_name;
            move_uploaded_file($_FILES["file_product"]["tmp_name"], $target_file_product);

            $productData = [
                'user_id' => $_SESSION['user_id'],
                'category_id' => $_POST['category_id'],
                'title' => $_POST['title'],
                'slug' => strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $_POST['title']))),
                'description' => $_POST['description'],
                'price' => $_POST['price'],
                'image_url' => $image_name,
                'file_url' => $file_name
            ];

            if ($productModel->addProduct($productData)) {
                header('Location: ' . BASEURL . '/admin');
                exit;
            } else {
                $data['error'] = 'Gagal menambahkan produk.';
            }
        }

        $this->view('templates/header', $data);
        $this->view('admin/add_product', $data);
        $this->view('templates/footer');
    }

    public function edit_product($id) {
        $data['title'] = 'Edit Produk - King Desain';
        $productModel = $this->model('Product_model');
        $data['product'] = $productModel->getProductById($id);
        $data['categories'] = $productModel->getCategories();

        if (!$data['product']) {
            header('Location: ' . BASEURL . '/admin');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $productData = [
                'category_id' => $_POST['category_id'],
                'title' => $_POST['title'],
                'slug' => strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $_POST['title']))),
                'description' => $_POST['description'],
                'price' => $_POST['price'],
                'status' => $_POST['status']
            ];

            // File Upload Logic (Only if new files are uploaded)
            $target_dir = "../public/uploads/";
            
            if (!empty($_FILES["image"]["name"])) {
                $image_name = time() . '_' . basename($_FILES["image"]["name"]);
                $target_file_image = $target_dir . $image_name;
                if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file_image)) {
                    $productData['image_url'] = $image_name;
                }
            }

            if (!empty($_FILES["file_product"]["name"])) {
                $file_name = time() . '_' . basename($_FILES["file_product"]["name"]);
                $target_file_product = $target_dir . $file_name;
                if (move_uploaded_file($_FILES["file_product"]["tmp_name"], $target_file_product)) {
                    $productData['file_url'] = $file_name;
                }
            }

            if ($productModel->updateProduct($id, $productData)) {
                header('Location: ' . BASEURL . '/admin');
                exit;
            } else {
                $data['error'] = 'Gagal memperbarui produk.';
            }
        }

        $this->view('templates/header', $data);
        $this->view('admin/edit_product', $data);
        $this->view('templates/footer');
    }

    public function delete_product($id) {
        $productModel = $this->model('Product_model');
        if ($productModel->deleteProduct($id)) {
             // In a real app, use flash messages
        }
        header('Location: ' . BASEURL . '/admin');
        exit;
    }

    public function free_content() {
        $data['title'] = 'Kelola Konten Gratis - King Desain';
        $productModel = $this->model('Product_model');
        
        $filters = ['is_free' => 1];
        // Admins should see all, including scheduled, so we use base filtering but since getAllProducts for admin shows all statuses, we just need to filter by is_free
        // However, standard getAllProducts doesn't have a 'show_scheduled' flag, but for admin user role it shows everything approved/pending/rejected/scheduled if logic in model is correct.
        // Wait, my model update for getAllProducts checked session role. If admin, it shows all. Correct.
        
        $data['products'] = $productModel->getAllProducts($filters);

        $this->view('templates/header', $data);
        $this->view('admin/free_content', $data);
        $this->view('templates/footer');
    }

    public function add_free_content() {
        $data['title'] = 'Tambah Konten Gratis - King Desain';
        $productModel = $this->model('Product_model');
        $data['categories'] = $productModel->getCategories();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Validation
            if (empty($_POST['title']) || empty($_POST['description']) || empty($_POST['category_id'])) {
                $data['error'] = 'Semua field wajib diisi.';
            } else {
                // File Upload Logic
                $target_dir = "../public/uploads/";
                
                // Ensure upload directory exists
                if (!file_exists($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }

                // Image Upload
                $image_name = '';
                if (!empty($_FILES["image"]["name"])) {
                    $image_name = time() . '_' . basename($_FILES["image"]["name"]);
                    move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $image_name);
                }

                // Content File Upload
                $file_name = '';
                if (!empty($_FILES["file_product"]["name"])) {
                    $file_name = time() . '_' . basename($_FILES["file_product"]["name"]);
                    move_uploaded_file($_FILES["file_product"]["tmp_name"], $target_dir . $file_name);
                }

                $productData = [
                    'user_id' => $_SESSION['user_id'],
                    'category_id' => $_POST['category_id'],
                    'title' => $_POST['title'],
                    'slug' => strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $_POST['title']))),
                    'description' => $_POST['description'],
                    'price' => 0, // Free
                    'image_url' => $image_name,
                    'file_url' => $file_name,
                    'is_free' => 1,
                    'status' => ($_POST['publish_option'] == 'now') ? 'approved' : 'scheduled',
                    'published_at' => ($_POST['publish_option'] == 'now') ? date('Y-m-d H:i:s') : $_POST['scheduled_date']
                ];

                if ($productModel->addProduct($productData)) {
                    // Log activity
                    $contentModel = $this->model('Content_model');
                    $contentModel->logActivity($_SESSION['user_id'], 'ADD_FREE_CONTENT', 'Added free content: ' . $productData['title']);
                    
                    header('Location: ' . BASEURL . '/admin/free_content');
                    exit;
                } else {
                    $data['error'] = 'Gagal menambahkan konten gratis.';
                }
            }
        }

        $this->view('templates/header', $data);
        $this->view('admin/add_free_content', $data);
        $this->view('templates/footer');
    }

    public function team() {
        $data['title'] = 'Manajemen Tim - King Desain';
        $teamModel = $this->model('Team_model');
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (isset($_POST['add'])) {
                // Handle Photo Upload
                $photo_name = null;
                if (!empty($_FILES["photo"]["name"])) {
                    $target_dir = "../public/uploads/team/";
                    if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
                    $photo_name = time() . '_' . basename($_FILES["photo"]["name"]);
                    move_uploaded_file($_FILES["photo"]["tmp_name"], $target_dir . $photo_name);
                }

                $teamData = [
                    'name' => $_POST['name'],
                    'position' => $_POST['position'],
                    'photo_url' => $photo_name,
                    'bio' => $_POST['bio']
                ];
                $teamModel->addTeamMember($teamData);
            } elseif (isset($_POST['delete'])) {
                $teamModel->deleteTeamMember($_POST['id']);
            }
            header('Location: ' . BASEURL . '/admin/team');
            exit;
        }

        $data['team'] = $teamModel->getAllTeamMembers();
        $this->view('templates/header', $data);
        $this->view('admin/team', $data);
        $this->view('templates/footer');
    }

    public function jobs() {
        $data['title'] = 'Manajemen Lowongan Kerja - King Desain';
        $jobModel = $this->model('Job_model');
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (isset($_POST['add'])) {
                $jobData = [
                    'title' => $_POST['title'],
                    'department' => $_POST['department'],
                    'location' => $_POST['location'],
                    'type' => $_POST['type'],
                    'description' => $_POST['description'],
                    'requirements' => $_POST['requirements'],
                    'benefits' => $_POST['benefits'],
                    'is_active' => isset($_POST['is_active']) ? 1 : 0
                ];
                $jobModel->addJob($jobData);
            } elseif (isset($_POST['delete'])) {
                $jobModel->deleteJob($_POST['id']);
            }
            header('Location: ' . BASEURL . '/admin/jobs');
            exit;
        }

        $data['jobs'] = $jobModel->getAllJobs();
        $this->view('templates/header', $data);
        $this->view('admin/jobs', $data);
        $this->view('templates/footer');
    }

    public function blog() {
        $data['title'] = 'Manajemen Blog - King Desain';
        $blogModel = $this->model('Blog_model');
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Add Post Logic
            if (isset($_POST['add'])) {
                 $image_name = null;
                 if (!empty($_FILES["image"]["name"])) {
                     $target_dir = "../public/uploads/blog/";
                     if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
                     $image_name = time() . '_' . basename($_FILES["image"]["name"]);
                     move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $image_name);
                 }

                 $postData = [
                     'user_id' => $_SESSION['user_id'],
                     'category_id' => $_POST['category_id'],
                     'title' => $_POST['title'],
                     'slug' => strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $_POST['title']))),
                     'excerpt' => $_POST['excerpt'],
                     'content' => $_POST['content'],
                     'image_url' => $image_name,
                     'status' => $_POST['status'],
                     'published_at' => $_POST['status'] == 'published' ? date('Y-m-d H:i:s') : null,
                     'meta_title' => $_POST['meta_title'] ?? null,
                     'meta_description' => $_POST['meta_description'] ?? null,
                     'meta_keywords' => $_POST['meta_keywords'] ?? null
                 ];
                 $blogModel->addPost($postData);
                 header('Location: ' . BASEURL . '/admin/blog');
                 exit;
            }
        }

        $data['posts'] = $blogModel->getPosts();
        $data['categories'] = $blogModel->getCategories();
        
        $this->view('templates/header', $data);
        $this->view('admin/blog', $data);
        $this->view('templates/footer');
    }

    public function backup_content() {
        // Backup content from Team, Jobs, Blog
        $teamModel = $this->model('Team_model');
        $jobModel = $this->model('Job_model');
        $blogModel = $this->model('Blog_model');

        $data = [
            'team' => $teamModel->getAllTeamMembers(),
            'jobs' => $jobModel->getAllJobs(),
            'blog_posts' => $blogModel->getPosts()
        ];

        $json = json_encode($data, JSON_PRETTY_PRINT);
        $filename = 'content_backup_' . date('Y-m-d_H-i-s') . '.json';

        header('Content-Type: application/json');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        echo $json;
        exit;
    }

    // --- Content Management Modules ---

    // 1. FAQ Module
    public function faq() {
        $data['title'] = 'Manajemen FAQ - King Desain';
        $contentModel = $this->model('Content_model');
        $data['faqs'] = $contentModel->getFaqs();
        
        $this->view('templates/header', $data);
        $this->view('admin/content/faq', $data);
        $this->view('templates/footer');
    }

    public function add_faq() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $contentModel = $this->model('Content_model');
            $data = [
                'question' => $_POST['question'],
                'answer' => $_POST['answer'],
                'category' => $_POST['category']
            ];
            $contentModel->addFaq($data);
            $contentModel->logActivity($_SESSION['user_id'], 'ADD_FAQ', 'Added FAQ: ' . substr($data['question'], 0, 50));
        }
        header('Location: ' . BASEURL . '/admin/faq');
        exit;
    }

    public function delete_faq($id) {
        $contentModel = $this->model('Content_model');
        $contentModel->deleteFaq($id);
        $contentModel->logActivity($_SESSION['user_id'], 'DELETE_FAQ', 'Deleted FAQ ID: ' . $id);
        header('Location: ' . BASEURL . '/admin/faq');
        exit;
    }

    // 2. Contact Module
    public function contact() {
        $data['title'] = 'Manajemen Kontak - King Desain';
        $contentModel = $this->model('Content_model');
        $data['contact'] = $contentModel->getContactInfo();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $updateData = [
                'id' => $_POST['id'],
                'address' => $_POST['address'],
                'phone' => $_POST['phone'],
                'email' => $_POST['email'],
                'operating_hours' => $_POST['operating_hours'],
                'map_embed_code' => $_POST['map_embed_code']
            ];
            $contentModel->updateContactInfo($updateData);
            $contentModel->logActivity($_SESSION['user_id'], 'UPDATE_CONTACT', 'Updated Contact Info');
            header('Location: ' . BASEURL . '/admin/contact');
            exit;
        }

        $this->view('templates/header', $data);
        $this->view('admin/content/contact', $data);
        $this->view('templates/footer');
    }

    // 3. Static Pages (Terms & Refund)
    public function page($key) {
        $data['title'] = 'Edit Halaman - King Desain';
        $contentModel = $this->model('Content_model');
        $data['page'] = $contentModel->getPageByKey($key);
        
        if (!$data['page']) {
            header('Location: ' . BASEURL . '/admin');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $content = $_POST['content'];
            $is_published = isset($_POST['is_published']) ? 1 : 0;
            
            $contentModel->updatePage($key, $content, $is_published);
            $contentModel->logActivity($_SESSION['user_id'], 'UPDATE_PAGE', "Updated page: $key");
            
            $data['page'] = $contentModel->getPageByKey($key);
            $data['success'] = 'Halaman berhasil diperbarui.';
        }

        $data['versions'] = $contentModel->getPageVersions($data['page']->id);

        $this->view('templates/header', $data);
        $this->view('admin/content/page_editor', $data);
        $this->view('templates/footer');
    }

    // 4. Payment Licenses
    public function licenses() {
        $data['title'] = 'Lisensi Pembayaran - King Desain';
        $contentModel = $this->model('Content_model');
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (isset($_POST['add_license'])) {
                $licenseData = [
                    'provider_name' => $_POST['provider_name'],
                    'license_number' => $_POST['license_number'],
                    'valid_until' => $_POST['valid_until'],
                    'status' => 'active'
                ];
                $contentModel->addLicense($licenseData);
                $contentModel->logActivity($_SESSION['user_id'], 'ADD_LICENSE', "Added license for: " . $licenseData['provider_name']);
            } elseif (isset($_POST['verify_license'])) {
                $id = $_POST['license_id'];
                $contentModel->verifyLicense($id);
                $contentModel->logActivity($_SESSION['user_id'], 'VERIFY_LICENSE', "Verified license ID: $id");
            } elseif (isset($_POST['delete_license'])) {
                $id = $_POST['license_id'];
                $contentModel->deleteLicense($id);
                $contentModel->logActivity($_SESSION['user_id'], 'DELETE_LICENSE', "Deleted license ID: $id");
            }
            header('Location: ' . BASEURL . '/admin/licenses');
            exit;
        }

        $data['licenses'] = $contentModel->getLicenses();
        
        $this->view('templates/header', $data);
        $this->view('admin/content/licenses', $data);
        $this->view('templates/footer');
    }

    // 5. Refund Settings
    public function refund_settings() {
        $data['title'] = 'Pengaturan Refund - King Desain';
        $contentModel = $this->model('Content_model');
        $data['settings'] = $contentModel->getRefundSettings();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $updateData = [
                'id' => $_POST['id'],
                'refund_period_days' => $_POST['refund_period_days'],
                'conditions' => $_POST['conditions'],
                'email_template' => $_POST['email_template']
            ];
            $contentModel->updateRefundSettings($updateData);
            $contentModel->logActivity($_SESSION['user_id'], 'UPDATE_REFUND_SETTINGS', 'Updated refund settings');
            header('Location: ' . BASEURL . '/admin/refund_settings');
            exit;
        }

        $this->view('templates/header', $data);
        $this->view('admin/content/refund_settings', $data);
        $this->view('templates/footer');
    }
}

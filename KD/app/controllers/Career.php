<?php

class Career extends Controller {
    public function index() {
        $data['title'] = 'Karir - King Desain';
        $jobModel = $this->model('Job_model');
        
        $active_only = true;
        $data['jobs'] = $jobModel->getAllJobs($active_only);

        $this->view('templates/header', $data);
        $this->view('career/index', $data);
        $this->view('templates/footer');
    }

    public function detail($id) {
        $jobModel = $this->model('Job_model');
        $data['job'] = $jobModel->getJobById($id);

        if (!$data['job'] || !$data['job']->is_active) {
            header('Location: ' . BASEURL . '/career');
            exit;
        }

        $data['title'] = $data['job']->title . ' - Karir King Desain';

        $this->view('templates/header', $data);
        $this->view('career/detail', $data);
        $this->view('templates/footer');
    }

    public function apply($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $jobModel = $this->model('Job_model');
            
            // File Upload for CV
            $target_dir = "../public/uploads/cv/";
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }

            $cv_name = time() . '_' . basename($_FILES["cv"]["name"]);
            $target_file = $target_dir . $cv_name;
            
            if (move_uploaded_file($_FILES["cv"]["tmp_name"], $target_file)) {
                $applicationData = [
                    'job_id' => $id,
                    'name' => $_POST['name'],
                    'email' => $_POST['email'],
                    'phone' => $_POST['phone'],
                    'cv_url' => $cv_name
                ];

                if ($jobModel->applyJob($applicationData)) {
                    $data['success'] = 'Lamaran Anda berhasil dikirim!';
                } else {
                    $data['error'] = 'Terjadi kesalahan sistem.';
                }
            } else {
                $data['error'] = 'Gagal mengupload CV.';
            }

            // Redirect back to detail with message (simulated by passing data if view supports it, or simple redirect)
            // Ideally use session flash, but for now:
            header('Location: ' . BASEURL . '/career/detail/' . $id . '?status=applied');
            exit;
        }
    }
}

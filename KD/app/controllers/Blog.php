<?php

class Blog extends Controller {
    public function index() {
        $data['title'] = 'Blog - King Desain';
        $blogModel = $this->model('Blog_model');
        
        $filters = [
            'status' => 'published',
            'search' => $_GET['search'] ?? '',
            'category_id' => $_GET['category'] ?? ''
        ];

        $data['posts'] = $blogModel->getPosts($filters);
        $data['categories'] = $blogModel->getCategories();

        $this->view('templates/header', $data);
        $this->view('blog/index', $data);
        $this->view('templates/footer');
    }

    public function detail($slug) {
        $blogModel = $this->model('Blog_model');
        $data['post'] = $blogModel->getPostBySlug($slug);

        if (!$data['post'] || $data['post']->status != 'published') {
            header('Location: ' . BASEURL . '/blog');
            exit;
        }

        // Increment view
        $blogModel->incrementViewCount($data['post']->id);

        $data['title'] = $data['post']->title . ' - Blog King Desain';
        $data['categories'] = $blogModel->getCategories();
        
        // Get related posts (simple implementation: same category)
        $data['related'] = $blogModel->getPosts([
            'status' => 'published',
            'category_id' => $data['post']->category_id
        ]);
        
        // Remove current post from related
        $data['related'] = array_filter($data['related'], function($p) use ($data) {
            return $p->id != $data['post']->id;
        });

        $this->view('templates/header', $data);
        $this->view('blog/detail', $data);
        $this->view('templates/footer');
    }
}

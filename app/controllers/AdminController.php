<?php
// app/controllers/AdminController.php

class AdminController extends Controller {
    public function index() {
        $leadModel = $this->model('Lead');
        $leads = $leadModel->getAllLeads();

        // ভিউতে ডাটা পাস করা
        $this->view('admin/index', ['leads' => $leads]);
    }
}
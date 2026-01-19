<?php

class HomeController extends Controller {

    public function index() {

        $message = null;

        // Handle form submit
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Basic validation
            $phone   = trim($_POST['phone']);
            $address = trim($_POST['address']);

            if (!empty($phone) && !empty($address)) {
                $lead = $this->model('Lead');
                $lead->save($phone, $address);
                $message = "Data submitted successfully!";
            } else {
                $message = "All fields are required!";
            }
        }

        // Load view
        $this->view('home', $message);
    }
}

<?php
class AuthController extends Controller {

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            echo "Login Logic Here";
        }
        $this->view('login');
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            echo "Register Logic Here";
        }
        $this->view('register');
    }

    public function logout() {
        session_destroy();
        header("Location: /auth/login");
    }
}

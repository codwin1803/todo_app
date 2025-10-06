<?php
// controllers/AuthController.php

class AuthController {
    public function showLoginForm() {
        require __DIR__ . '/../views/login.php';
    }

    public function login() {
        session_start();

        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        // TODO: Replace with real user authentication (DB check)
        if ($username === 'admin' && $password === 'password') {
            $_SESSION['user'] = $username;
            header('Location: /todos');
            exit;
        } else {
            $error = "Invalid username or password";
            require __DIR__ . '/../views/login.php';
        }
    }
}

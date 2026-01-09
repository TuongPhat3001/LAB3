<?php

require_once __DIR__ . '/../Models/User.php';

class RegisterController
{
    private $userModel;

    public function __construct($pdo)
    {
        $this->userModel = new User($pdo);
    }

    public function register($username, $email, $password)
    {
        if (empty($username) || empty($email) || empty($password)) {
            return ['success' => false, 'message' => 'All fields are required'];
        }

        if ($this->userModel->findByEmail($email)) {
            return ['success' => false, 'message' => 'Email already exists'];
        }

        $result = $this->userModel->register($username, $email, $password);

        if ($result) {
            return ['success' => true, 'message' => 'Register successful'];
        }

        return ['success' => false, 'message' => 'Register failed'];
    }
}
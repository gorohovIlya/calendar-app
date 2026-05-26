<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../session.php';

class AuthController
{
    protected $userModel;
    protected $session;
    
    public function __construct() {
        $this->userModel = new User();
        $this->session = new Session();
    }
    
    public function showLoginForm()
    {
        include 'views/login.php';
    }
    
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /index.php?action=login');
            exit;
        }
        
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        
        if (empty($email) || empty($password)) {
            $this->session->put('error', 'Заполните все поля');
            header('Location: /index.php?action=login');
            exit;
        }
        
        $user = $this->userModel->findByEmail($email);
        
        if ($user && password_verify($password, $user['password_hash'])) {
            $this->session->put('user_id', $user['id']);
            $this->session->put('user_name', $user['name']);
            $this->session->put('user_email', $user['email']);
            header('Location: /index.php?action=main');
            exit;
        } else {
            $this->session->put('error', 'Неверный email или пароль');
            header('Location: /index.php?action=login');
            exit;
        }
    }
    
    public function logout()
    {
        $this->session->remove('user_id');
        $this->session->remove('user_name');
        $this->session->remove('user_email');
        header('Location: /index.php?action=login');
        exit;
    }
    
    public function checkAuth()
    {
        $userId = $this->session->get('user_id');
        if (!$userId) {
            header('Location: /index.php?action=login');
            exit;
        }
        return $userId;
    }
}
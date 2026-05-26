<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../session.php';

class RegisterController
{
    protected $userModel;
    protected $session;
    protected $validation_rules = [
        'name' => '/^[a-zA-Zа-яА-Я][a-zA-Zа-яА-Я\d]{2,24}$/u',
        'email' => '/^[\w.-]+@([a-zа-я\d][a-zа-я\d-]*\.)+[a-zа-я]{2,16}$/ui',
        'password' => '/^[a-z\d!@#$%^&*()_+={}\[\]|\\;:\"\'<>,.?\/\-]{8,}$/i'
    ];

    protected $russian_titles = [
        'name' => 'Имя',
        'email' => 'Email',
        'password' => 'Пароль'
    ];
    protected $errors = [];

    public function __construct() {
        $this->userModel = new User();
        $this->session = new Session();
    }

    protected function validate(): bool
    {
        foreach($this->validation_rules as $key => $rule) {
            if (!isset($_POST[$key]) || empty($_POST[$key])) {
                $this->errors[$key] = "Введите " . $this->russian_titles[$key];
            }
            elseif (!preg_match($rule, $_POST[$key])) {
                $this->errors[$key] = $this->russian_titles[$key] . ": недопустимый формат";
            }
        }
        
        if (empty($this->errors['email'])) {
            $existingUser = $this->userModel->findByEmail($_POST['email']);
            if ($existingUser) {
                $this->errors['email'] = "Пользователь с таким email уже существует";
            }
        }

        return empty($this->errors);
    }

    public function showRegisterForm()
    {
        include 'views/register.php';
    }
    
    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /index.php?action=register');
            exit;
        }
        
        if ($this->validate()) {
            $password_hash = password_hash($_POST['password'], PASSWORD_BCRYPT);
            $result = $this->userModel->createUser(
                $_POST['name'], 
                $_POST['email'], 
                $password_hash
            );
            
            if ($result) {
                $this->session->put('success', 'Регистрация успешна! Теперь вы можете войти.');
                header('Location: /index.php?action=login');
                exit;
            } else {
                $this->errors['general'] = 'Ошибка при регистрации. Попробуйте позже.';
            }
        }
        
        include 'views/register.php';
    }
}
<?php

require_once __DIR__ . '/../models/Event.php';
require_once __DIR__ . '/../session.php';
require_once __DIR__ . '/AuthController.php';

class EventController
{
    protected $eventModel;
    protected $session;
    protected $auth;
    
    public function __construct() {
        $this->eventModel = new Event();
        $this->session = new Session();
        $this->auth = new AuthController();
    }
    
    public function index()
    {
        $userId = $this->auth->checkAuth();
        
        $this->eventModel->markOverdueEvents($userId);
        
        $events = $this->eventModel->getUpcomingEvents($userId);
        
        include 'views/main.php';
    }
    
    public function store()
    {
        $userId = $this->auth->checkAuth();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /index.php?action=main');
            exit;
        }
        
        $event = [
            'topic' => $_POST['topic'] ?? '',
            'type' => $_POST['type'] ?? 'task',
            'place' => $_POST['place'] ?? '',
            'datetime' => $_POST['datetime'] ?? '',
            'duration' => $_POST['duration'] ?? 60,
            'comment' => $_POST['comment'] ?? ''
        ];
        
        if (empty($event['topic']) || empty($event['datetime'])) {
            $this->session->put('error', 'Заполните обязательные поля (Тема и Дата/время)');
            header('Location: /index.php?action=main');
            exit;
        }
        
        $result = $this->eventModel->addEvent($userId, $event);
        
        if ($result) {
            $this->session->put('success', 'Событие успешно добавлено');
        } else {
            $this->session->put('error', 'Ошибка при добавлении события');
        }
        
        header('Location: /index.php?action=main');
        exit;
    }
    
    public function current()
    {
        $userId = $this->auth->checkAuth();
        $this->eventModel->markOverdueEvents($userId);
        $events = $this->eventModel->getUpcomingEvents($userId);
        $title = 'Текущие задачи';
        include 'views/events_list.php';
    }
    
    public function overdue()
    {
        $userId = $this->auth->checkAuth();
        $this->eventModel->markOverdueEvents($userId);
        $events = $this->eventModel->getEventsByStatus($userId, 'overdue');
        $title = 'Просроченные задачи';
        include 'views/events_list.php';
    }
    
    public function completed()
    {
        $userId = $this->auth->checkAuth();
        $events = $this->eventModel->getEventsByStatus($userId, 'completed');
        $title = 'Выполненные задачи';
        include 'views/events_list.php';
    }
    
    public function byDate()
    {
        $userId = $this->auth->checkAuth();
        $date = $_GET['date'] ?? date('Y-m-d');
        $events = $this->eventModel->getEventsByDate($userId, $date);
        $title = 'Задачи на ' . date('d.m.Y', strtotime($date));
        include 'views/events_list.php';
    }
    
    public function showDateForm()
    {
        $userId = $this->auth->checkAuth();
        include 'views/select_date.php';
    }
    
    public function edit()
    {
        $userId = $this->auth->checkAuth();
        $eventId = $_GET['id'] ?? 0;
        
        $event = $this->eventModel->getEventById($eventId, $userId);
        
        if (!$event) {
            $this->session->put('error', 'Событие не найдено');
            header('Location: /index.php?action=main');
            exit;
        }
        
        include 'views/event_edit.php';
    }
    
    public function update()
    {
        $userId = $this->auth->checkAuth();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /index.php?action=main');
            exit;
        }
        
        $eventId = $_POST['id'] ?? 0;
        
        $params = [
            'topic' => $_POST['topic'] ?? '',
            'type' => $_POST['type'] ?? 'task',
            'place' => $_POST['place'] ?? '',
            'datetime' => $_POST['datetime'] ?? '',
            'duration' => $_POST['duration'] ?? 60,
            'comment' => $_POST['comment'] ?? '',
            'status' => $_POST['status'] ?? 'pending'
        ];
        
        $result = $this->eventModel->editEvent($eventId, $userId, $params);
        
        if ($result) {
            $this->session->put('success', 'Событие обновлено');
        } else {
            $this->session->put('error', 'Ошибка при обновлении');
        }
        
        header('Location: /index.php?action=main');
        exit;
    }
    
    public function complete()
    {
        $userId = $this->auth->checkAuth();
        $eventId = $_GET['id'] ?? 0;
        
        $result = $this->eventModel->markEventAsCompleted($eventId, $userId);
        
        if ($result) {
            $this->session->put('success', 'Задача отмечена как выполненная');
        } else {
            $this->session->put('error', 'Ошибка');
        }
        
        header('Location: /index.php?action=main');
        exit;
    }
    
    public function delete()
    {
        $userId = $this->auth->checkAuth();
        $eventId = $_GET['id'] ?? 0;
        
        $result = $this->eventModel->deleteEvent($eventId, $userId);
        
        if ($result) {
            $this->session->put('success', 'Событие удалено');
        } else {
            $this->session->put('error', 'Ошибка при удалении');
        }
        
        header('Location: /index.php?action=main');
        exit;
    }
}
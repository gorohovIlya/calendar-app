<!DOCTYPE html>
<html>
<head>
    <title>Мой календарь</title>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #ddd; }
        .nav { margin-bottom: 20px; }
        .nav a { margin-right: 15px; text-decoration: none; color: #4CAF50; }
        .form-container { background: #f9f9f9; padding: 20px; margin-bottom: 30px; border: 1px solid #ddd; }
        .form-group { margin-bottom: 15px; }
        label { display: inline-block; width: 120px; font-weight: bold; }
        input, select, textarea { padding: 8px; width: 300px; border: 1px solid #ddd; }
        textarea { height: 80px; }
        button { padding: 10px 20px; background: #4CAF50; color: white; border: none; cursor: pointer; }
        .events-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .events-table th, .events-table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .events-table th { background: #f2f2f2; }
        .status-pending { color: orange; }
        .status-completed { color: green; }
        .status-overdue { color: red; }
        .actions a { margin-right: 10px; text-decoration: none; }
        .message { padding: 10px; margin-bottom: 20px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .user-info { font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Мой календарь</h1>
            <div class="user-info">
                Привет, <?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?>!
                <a href="/index.php?action=logout">Выйти</a>
            </div>
        </div>
        
        <?php if ($success = $_SESSION['success'] ?? null): ?>
            <div class="message success"><?= htmlspecialchars($success) ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        
        <?php if ($error = $_SESSION['error'] ?? null): ?>
            <div class="message error"><?= htmlspecialchars($error) ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
        
        <div class="nav">
            <a href="/index.php?action=main">Главная</a>
            <a href="/index.php?action=current">Текущие задачи</a>
            <a href="/index.php?action=overdue">Просроченные</a>
            <a href="/index.php?action=completed">Выполненные</a>
            <a href="/index.php?action=select-date">Поиск по дате</a>
        </div>
        
        <div class="form-container">
            <h2>Добавить новую задачу</h2>
            <form method="POST" action="/index.php?action=store">
                <div class="form-group">
                    <label>Тема:*</label>
                    <input type="text" name="topic" required>
                </div>
                <div class="form-group">
                    <label>Тип:</label>
                    <select name="type">
                        <option value="meeting">Встреча</option>
                        <option value="call">Звонок</option>
                        <option value="conference">Совещание</option>
                        <option value="task">Дело</option>
                        <option value="other">Другое</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Место:</label>
                    <input type="text" name="place">
                </div>
                <div class="form-group">
                    <label>Дата и время:*</label>
                    <input type="datetime-local" name="datetime" required>
                </div>
                <div class="form-group">
                    <label>Длительность (мин):</label>
                    <input type="number" name="duration" value="60">
                </div>
                <div class="form-group">
                    <label>Комментарий:</label>
                    <textarea name="comment"></textarea>
                </div>
                <button type="submit">Добавить</button>
            </form>
        </div>
        
        <h2>Ближайшие задачи</h2>
        <table>
            <thead>
                <tr>
                    <th>Тема</th>
                    <th>Тип</th>
                    <th>Место</th>
                    <th>Дата и время</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($events)): ?>
                <tr>
                    <td colspan="6">Нет предстоящих задач</td>
                </tr>
                <?php else: ?>
                    <?php foreach ($events as $event): ?>
                    <tr>
                        <td><a href="/index.php?action=edit&id=<?= $event['id'] ?>"><?= htmlspecialchars($event['topic']) ?></a></td>
                        <td><?= htmlspecialchars($event['type']) ?></td>
                        <td><?= htmlspecialchars($event['place']) ?></td>
                        <td><?= date('d.m.Y H:i', strtotime($event['datetime'])) ?></td>
                        <td class="status-<?= $event['status'] ?>"><?= $event['status'] == 'pending' ? 'Ожидает' : ($event['status'] == 'completed' ? 'Выполнено' : 'Просрочено') ?></td>
                        <td>
                            <a href="/index.php?action=edit&id=<?= $event['id'] ?>">Ред.</a>
                            <?php if ($event['status'] == 'pending'): ?>
                                <a href="/index.php?action=complete&id=<?= $event['id'] ?>">Выполнить</a>
                            <?php endif; ?>
                            <a href="/index.php?action=delete&id=<?= $event['id'] ?>" onclick="return confirm('Удалить задачу?')">Уд.</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
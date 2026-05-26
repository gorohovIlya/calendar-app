<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($title) ?></title>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .nav { margin-bottom: 20px; }
        .nav a { margin-right: 15px; text-decoration: none; color: #4CAF50; }
        .events-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .events-table th, .events-table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .events-table th { background: #f2f2f2; }
        .status-pending { color: orange; }
        .status-completed { color: green; }
        .status-overdue { color: red; }
        .actions a { margin-right: 10px; text-decoration: none; }
        .back-link { margin-top: 20px; display: inline-block; }
        .message { padding: 10px; margin-bottom: 20px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><?= htmlspecialchars($title) ?></h1>
            <a href="/index.php?action=logout">Выйти</a>
        </div>
        
        <?php if ($success = $_SESSION['success'] ?? null): ?>
            <div class="message success"><?= htmlspecialchars($success) ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        
        <div class="nav">
            <a href="/index.php?action=main">Главная</a>
            <a href="/index.php?action=current">Текущие задачи</a>
            <a href="/index.php?action=overdue">Просроченные</a>
            <a href="/index.php?action=completed">Выполненные</a>
            <a href="/index.php?action=select-date">Поиск по дате</a>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Тема</th>
                    <th>Тип</th>
                    <th>Место</th>
                    <th>Дата и время</th>
                    <th>Длительность</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($events)): ?>
                <tr>
                    <td colspan="7">Нет задач</td>
                </tr>
                <?php else: ?>
                    <?php foreach ($events as $event): ?>
                    <tr>
                        <td><a href="/index.php?action=edit&id=<?= $event['id'] ?>"><?= htmlspecialchars($event['topic']) ?></a></td>
                        <td><?= htmlspecialchars($event['type']) ?></td>
                        <td><?= htmlspecialchars($event['place'] ?: '-') ?></td>
                        <td><?= date('d.m.Y H:i', strtotime($event['datetime'])) ?></td>
                        <td><?= $event['duration'] ?> мин</td>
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
        
        <a href="/index.php?action=main" class="back-link">← На главную</a>
    </div>
</body>
</html>
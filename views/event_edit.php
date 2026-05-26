<!DOCTYPE html>
<html>
<head>
    <title>Редактирование задачи</title>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; }
        .container { max-width: 600px; margin: 0 auto; }
        .form-group { margin-bottom: 15px; }
        label { display: inline-block; width: 120px; font-weight: bold; }
        input, select, textarea { padding: 8px; width: 300px; border: 1px solid #ddd; }
        textarea { height: 80px; }
        button { padding: 10px 20px; background: #4CAF50; color: white; border: none; cursor: pointer; }
        .delete-btn { background: #f44336; margin-left: 10px; }
        a { text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Редактирование задачи</h1>
        
        <form method="POST" action="/index.php?action=update">
            <input type="hidden" name="id" value="<?= $event['id'] ?>">
            
            <div class="form-group">
                <label>Тема:*</label>
                <input type="text" name="topic" value="<?= htmlspecialchars($event['topic']) ?>" required>
            </div>
            
            <div class="form-group">
                <label>Тип:</label>
                <select name="type">
                    <option value="meeting" <?= $event['type'] == 'meeting' ? 'selected' : '' ?>>Встреча</option>
                    <option value="call" <?= $event['type'] == 'call' ? 'selected' : '' ?>>Звонок</option>
                    <option value="conference" <?= $event['type'] == 'conference' ? 'selected' : '' ?>>Совещание</option>
                    <option value="task" <?= $event['type'] == 'task' ? 'selected' : '' ?>>Дело</option>
                    <option value="other" <?= $event['type'] == 'other' ? 'selected' : '' ?>>Другое</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Место:</label>
                <input type="text" name="place" value="<?= htmlspecialchars($event['place']) ?>">
            </div>
            
            <div class="form-group">
                <label>Дата и время:*</label>
                <input type="datetime-local" name="datetime" value="<?= date('Y-m-d\TH:i', strtotime($event['datetime'])) ?>" required>
            </div>
            
            <div class="form-group">
                <label>Длительность (мин):</label>
                <input type="number" name="duration" value="<?= $event['duration'] ?>">
            </div>
            
            <div class="form-group">
                <label>Комментарий:</label>
                <textarea name="comment"><?= htmlspecialchars($event['comment']) ?></textarea>
            </div>
            
            <div class="form-group">
                <label>Статус:</label>
                <select name="status">
                    <option value="pending" <?= $event['status'] == 'pending' ? 'selected' : '' ?>>Ожидает</option>
                    <option value="completed" <?= $event['status'] == 'completed' ? 'selected' : '' ?>>Выполнено</option>
                    <option value="overdue" <?= $event['status'] == 'overdue' ? 'selected' : '' ?>>Просрочено</option>
                </select>
            </div>
            
            <button type="submit">Сохранить</button>
            <a href="/index.php?action=main">Отмена</a>
        </form>
    </div>
</body>
</html>
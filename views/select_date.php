<!DOCTYPE html>
<html>
<head>
    <title>Выбор даты</title>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; }
        .container { max-width: 400px; margin: 0 auto; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="date"] { width: 100%; padding: 8px; border: 1px solid #ddd; box-sizing: border-box; }
        button { padding: 10px 20px; background: #4CAF50; color: white; border: none; cursor: pointer; }
        a { color: #4CAF50; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Задачи на конкретную дату</h1>
        
        <form method="GET" action="/index.php">
            <input type="hidden" name="action" value="by-date">
            
            <div class="form-group">
                <label>Выберите дату:</label>
                <input type="date" name="date" value="<?= date('Y-m-d') ?>" required>
            </div>
            
            <button type="submit">Показать задачи</button>
        </form>
        
        <p style="margin-top: 20px;"><a href="/index.php?action=main">← На главную</a></p>
    </div>
</body>
</html>
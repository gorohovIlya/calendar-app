<!DOCTYPE html>
<html>
<head>
    <title>Вход в календарь</title>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; }
        .container { max-width: 400px; margin: 0 auto; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%; padding: 8px; border: 1px solid #ddd; box-sizing: border-box;
        }
        button { padding: 10px 20px; background: #4CAF50; color: white; border: none; cursor: pointer; }
        .error { color: red; margin-bottom: 15px; padding: 10px; background: #ffeeee; border: 1px solid red; }
        .success { color: green; margin-bottom: 15px; padding: 10px; background: #eeffee; border: 1px solid green; }
        a { color: #4CAF50; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Вход в систему</h1>
        
        <?php if ($error = $_SESSION['error'] ?? null): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
        
        <?php if ($success = $_SESSION['success'] ?? null): ?>
            <div class="success"><?= htmlspecialchars($success) ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        
        <form method="POST" action="/index.php?action=login">
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Пароль:</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit">Войти</button>
        </form>
        <p style="margin-top: 20px;">Нет аккаунта? <a href="/index.php?action=register">Зарегистрироваться</a></p>
    </div>
</body>
</html>
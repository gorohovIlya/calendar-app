<!DOCTYPE html>
<html>
<head>
    <title>Регистрация</title>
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
        .error-list { color: red; font-size: 14px; margin-top: 5px; }
        a { color: #4CAF50; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Регистрация</h1>
        
        <?php if (!empty($errors['general'])): ?>
            <div class="error"><?= htmlspecialchars($errors['general']) ?></div>
        <?php endif; ?>
        
        <form method="POST" action="/index.php?action=register">
            <div class="form-group">
                <label>Имя (минимум 3 символа):</label>
                <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                <?php if (!empty($errors['name'])): ?>
                    <div class="error-list"><?= htmlspecialchars($errors['name']) ?></div>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                <?php if (!empty($errors['email'])): ?>
                    <div class="error-list"><?= htmlspecialchars($errors['email']) ?></div>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label>Пароль (минимум 8 символов):</label>
                <input type="password" name="password" required>
                <?php if (!empty($errors['password'])): ?>
                    <div class="error-list"><?= htmlspecialchars($errors['password']) ?></div>
                <?php endif; ?>
            </div>
            <button type="submit">Зарегистрироваться</button>
        </form>
        <p style="margin-top: 20px;">Уже есть аккаунт? <a href="/index.php?action=login">Войти</a></p>
    </div>
</body>
</html>
<?php session_start() ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/auth.css">
    <title>Авторизация</title>
</head>

<body>
    <a href="">Просто ссылка</a>
    <div class="auth-container">
        <form action="app/actions/do_login.php" method="POST" autocomplete="none">
            <div class="form-item">
                <h1>Авторизация</h1>
                <a href="">На главную</a>
                <?php if (!empty($_SESSION['last_error'])): ?>
                    <p style="color: orange"><?= $_SESSION['last_error'] ?></p>
                <?php endif; ?>
            </div>
            <div class="form-item">
                <span>Почта/Логин</span>
                <input class="my-input" type="text" name="login">
            </div>
            <div class="form-item">
                <span>Пароль</span>
                <input class="my-input" type="password" name="password">
            </div>
            <input class="btn-auth" type="submit" value="Войти">
        </form>
    </div>
</body>

</html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="app/actions/do_register.php" method="POST">
        <?php if (!empty($_SESSION['last_error'])): ?>
            <p><?= $_SESSION['last_error'] ?></p>
        <?php endif; ?>
        <input type="text" placeholder="Login" name="login" required>
        <input type="password" placeholder="Password" name="password" required>
        <input type="number" placeholder="Age" name="age" required>
        <input type="email" placeholder="Email" name="email" required>
        <input type="submit" value="Зарегистрироваться">
    </form>
</body>

</html>
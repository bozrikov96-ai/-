<?php
session_start();
$stmt= new PDO("mysql:host=localhost;bdname=tabl","root","root");
$stmt=$conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$result =$stmt->fetch();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style/account.css">
</head>
<body>
    <div class="container">
         <?php if ($_SESSION['uid']): ?>
                <p>Добро пожаловать </p>
            <?php else: ?>
                <h1>Вы не авторизованны</h1>
                <a href=""></a>
            <?php endif; ?>
        <div class="header">
            <img src="" alt="">
            <h1><?=$item['name']?></h1>
        </div>
        <div class="main">
            <h2><?=$item['name']?></h2>
            <h2><?=$item['Login']?></h2>
            <h2><?=$item['password']?></h2>

        </div>
        <div class="order">
            <div class="row-order">

            </div>
            
        </div>
    </div>
</body>
</html>
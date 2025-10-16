<?php
session_start();
$conn = new PDO("mysql:host=localhost;dbname=tabl", "root", "root");
$stmt = $conn->prepare("SELECT * FROM goods");
$stmt->execute();
$result = $stmt->fetchAll();
// var_dump($result);


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style/style.css">
</head>

<body>
     <?php if ($_SESSION['uid']): ?>
                <p>Добро пожаловать </p>
            <?php else: ?>
                <h1>Вы не авторизованны</h1>
                <a href=""></a>
            <?php endif; ?>
    <div class="container">
        <div class="nav">
            <div class="button">
                <a href="">Daschboard</a>
            </div>
            <div class="links">
                <div class="absolute">
                    <a href="">Leaderboard</a>
                    <img src="" alt="">
                </div>
                <div class="absolute">
                    <a href="">Leaderboard</a>
                    <img src="" alt="">
                </div>
                <div class="absolute">
                    <a href="">Leaderboard</a>
                    <img src="" alt="">
                </div>
                <div class="absolute">
                    <a href="">Leaderboard</a>
                    <img src="" alt="">
                </div>
                <div class="absolute">
                    <a href="">Leaderboard</a>
                    <img src="" alt="">
                </div>
                <div class="absolute">
                    <a href="">Leaderboard</a>
                    <img src="" alt="">
                </div>
                <!-- <a href=""></a> -->
            </div>
            <div class="dab">
                <img src="" alt="">
                <h3>Dabang Pro</h3>
                <p>Loglklk PRO</p>
                <a href="">Get Pro</a>
            </div>
        </div>
        <div class="hero">
            <div class="header">
                <div class="logo">
                    <h1>Dashboard</h1>
                </div>
                <div class="search">
                    <input type="search">
                </div>
                <div class="lag">
                    <img src="" alt="">
                </div>
                <div class="bell">
                    <a href="account.php"><img src="" alt=""></a>
                    
                </div>
                <div class="aco">
                    <a href="auth.php"><img sr="" alt=""></a>
                </div>
            </div>
            <div class="main">
                <div class="row">
                    <div class="section1">
                        <div class="absolute-h3">
                            <div class="h3">
                                <h3>Today sales</h3>
                                <p>Sales Summery</p>
                            </div>
                            <a href="#">Export</a>
                        </div>

                        <div class="absolute-total">
                            <?php foreach ($result as $item): ?>
                                <div class="total">
                                    <img src="" alt="">
                                    <h4><?= $item['name'] ?></h4>
                                    <p><?= $item['discription'] ?></p>
                                    <p><?= $item['price'] ?></p>
                                </div>
                            <?php endforeach; ?>

                        </div>
                    </div>
                    <div class="section2">
                        <div class="visitor"></div>
                    </div>
                </div>
                <div class="row">
                    <div class="section3">
                        <div class="totreve"></div>
                    </div>
                    <div class="section4">

                    </div>
                    <div class="section4">

                    </div>
                </div>
                <div class="row">
                    <div class="section3">

                    </div>
                    <div class="section4">

                    </div>
                    <div class="section4">

                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
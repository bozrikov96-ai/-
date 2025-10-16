<?php
session_start();
$conn = new PDO("mysql:
    host=localhost;
    dbname=coffetime",
    "root",
    "root"
);

$stmt = $conn->prepare("SELECT * FROM goods");
$stmt->execute();
$result = $stmt->fetchAll();
$pageData = [
    "css" => "css/style.css"
]
?>
<?php require_once 'templates/header.php'; ?>
<main>
    <!-- Hero-Секция -->
    <section id="hero">
        <div class="hero-container">
            <div class="hero-content">
                <div class="hero-info-container">
                    <h1>!Добро пожаловать в <span>#CoffeTime</span></h1>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Eius velit dolorem quos quia illum
                        aliquid optio quidem tenetur, ratione repellat soluta recusandae earum maiores similique ad
                        sunt! Omnis, distinctio vitae.</p>
                    <a href="" class="btn">Посмотреть</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Секция с товарами -->
    <section>
        <div class="goods-wrapper">
            <h1>Напитки #CoffeTime</h1>
            <div class="goods-container">
                <?php foreach ($result as $good): ?>
                    <div class="card">
                        <div class="card-header">

                        </div>
                        <div class="card-content">
                            <h3><?= $good['title'] ?></h3>
                            <p><?= $good['description'] ?></p>
                            <p class="price"><?= $good['price'] ?>р.</p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Секция наши преимущества -->
    <section class="advantage-container">
        <h1>Наши преимущества</h1>
        <div class="advantage-wrapper">
            <div class="advantage-card">
                <h1>☕</h1>
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Quod, blanditiis exercitationem.
                    Corrupti, natus quisquam? Quibusdam?</p>
            </div>
            <div class="advantage-card">
                <h1>🚚</h1>
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Quod, blanditiis exercitationem.
                    Corrupti, natus quisquam? Quibusdam?</p>
            </div>
            <div class="advantage-card">
                <h1>👩</h1>
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Quod, blanditiis exercitationem.
                    Corrupti, natus quisquam? Quibusdam?</p>
            </div>
        </div>
    </section>
</main>
<?php require_once 'templates/footer.php'; ?>
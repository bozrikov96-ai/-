<?php
session_start();
$pageData = [
    "css" => ["css/profile.css"],
];


require_once 'templates/header.php';
require_once 'app/functions.php';

if (!isLogged()) {
    redirect("login");
}
$user = getCurrentUser($_SESSION['user']['id']);

?>

<div class="profile-container">
    <div class="header">
        <img src="https://via.placeholder.com/120" alt="Аватар пользователя" class="avatar">
        <h1 class="name"><?= $user['firstname'] . " " . $user['surname'] ?></h1>
        <div class="username"><?= $user['email'] ?></div>
    </div>

    <div class="info-grid">
        <div class="info-item">
            <h3>Возраст</h3>
            <p><?= $user['age'] ?> лет</p>
        </div>
        <div class="info-item">
            <h3>Телефон</h3>
            <p><?= $user['phone'] ?></p>
        </div>
        <div class="info-item">
            <h3>Зарегистрирован</h3>
            <p><?= $user['created_at'] ?></p>
        </div>
        <div class="info-item">
            <h3>Статус</h3>
            <p><?= $user['status'] ?></p>
        </div>
    </div>

    <div class="orders-section">
        <h2>История заказов</h2>
        <div class="order-item">
            <h4>Заказ #1001</h4>
            <p>2 кофе, 1 круассан — 14.10.2025, 15:30</p>
        </div>
        <div class="order-item">
            <h4>Заказ #0998</h4>
            <p>1 латте, 2 маффина — 10.10.2025, 09:15</p>
        </div>
        <div class="order-item">
            <h4>Заказ #0987</h4>
            <p>3 капучино, 1 торт — 05.10.2025, 18:45</p>
        </div>
    </div>

    <div class="footer">
        &copy; 2025 CoffeTime. Вкус, который объединяет.
    </div>
</div>

<?php require_once 'templates/footer.php' ?>
<?php
$conn = new PDO("mysql:
    host=localhost;
    dbname=coffetime",
    "root",
    "root"
);

$title = $_POST['title'] ?? null;
$stmt = $conn->prepare("SELECT * 
FROM goods 
WHERE title = ?");
$stmt->execute([$title]);
$result = $stmt->fetch();
?>

<form method="post">
    <input type="text" name="title">
    <input type="submit" value="Найти">
</form>
<?php if (!empty($result)): ?>
    <h1><?= "Название: " . $result['title'] . "; <br> Описание: " . $result['description'] . "; <br> Цена: " . $result['price'] ?> </h1>
<?php else: ?>
    <h1>Введите название товара выше</h1>
<?php endif; ?>
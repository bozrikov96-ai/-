<?php
session_start();
$conn = new PDO("mysql:host=localhost;dbname=tabl", "root", "root");
$login = $_POST['login'];
$password = $_POST['password'];

// var_dump($login, $password);
$stmt = $conn->prepare("SELECT * FROM users WHERE Login=? AND password=?");
$stmt->execute([$login,$password]);
$user = $stmt->fetch();
// var_dump($user);


if($stmt->rowCount()){
    $_SESSION ['uid'] = $user ['id'];
    header ("Location: http://ok/");
}else {
    $_SESSION ['last_error'] = "Данные введены неверно!";
    header("Location:  http://ok/auth.php");
}




?>
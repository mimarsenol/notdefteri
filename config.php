<?php
$pdo = new PDO("mysql:host=localhost;dbname=turkiye_notlar;charset=utf8mb4", "root", ""); // kullanıcı adı ve şifreyi düzenle
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>

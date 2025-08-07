<?php
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $city = trim($_POST["city"]);
    $note = trim($_POST["note"]);
    $photoName = null;

    // Fotoğraf işle
    $uploadDir = "uploads/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    if (!empty($_FILES["photo"]["name"])) {
        $file = $_FILES["photo"];
        $ext = pathinfo($file["name"], PATHINFO_EXTENSION);
        $safeName = uniqid("img_") . "." . $ext;

        if (move_uploaded_file($file["tmp_name"], $uploadDir . $safeName)) {
            $photoName = $safeName;
        }
    }

    // Veritabanına kaydet
    if (!empty($note) && !empty($city) && !empty($username)) {
        $stmt = $pdo->prepare("INSERT INTO notes (username, city, note, photo) VALUES (?, ?, ?, ?)");
        $stmt->execute([$username, $city, $note, $photoName]);
    }

    header("Location: index.php");
    exit;
}

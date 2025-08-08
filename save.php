<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Geçersiz istek');
}

$username = trim($_POST['username'] ?? '');
$city = trim($_POST['city'] ?? '');
$note = trim($_POST['note'] ?? '');
$photoName = null;

if (!$username || !$city || !$note) {
    die('Tüm alanları doldurun.');
}

// Fotoğraf yükleme
if (!empty($_FILES['photo']['name'])) {
    $photoTmp = $_FILES['photo']['tmp_name'];
    $photoName = time() . '_' . basename($_FILES['photo']['name']);
    $targetPath = __DIR__ . '/uploads/' . $photoName;

    // Uploads klasörü yoksa oluştur
    if (!is_dir(__DIR__ . '/uploads')) {
        mkdir(__DIR__ . '/uploads', 0777, true);
    }

    move_uploaded_file($photoTmp, $targetPath);
}

// Veritabanına kaydet
$stmt = $pdo->prepare("
    INSERT INTO notes (username, city, note, photo, is_news, views, verified_count, created_at)
    VALUES (?, ?, ?, ?, 0, 0, 0, NOW())
");
$stmt->execute([$username, $city, $note, $photoName]);

header("Location: index.php");
exit;

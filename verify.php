<?php
require 'config.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['note_id'])) {
  echo json_encode(['status' => 'error', 'message' => 'Geçersiz istek']);
  exit;
}

$note_id = (int) $_POST['note_id'];
$user_ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

// Daha önce aynı IP bu note'a doğrulama yapmış mı?
$check = $pdo->prepare("SELECT COUNT(*) FROM note_verifications WHERE note_id = ? AND user_ip = ?");
$check->execute([$note_id, $user_ip]);
if ($check->fetchColumn() > 0) {
  // Mevcut durumları yine döndürelim
  $st = $pdo->prepare("SELECT verified_count, views, is_news FROM notes WHERE id = ?");
  $st->execute([$note_id]);
  $row = $st->fetch(PDO::FETCH_ASSOC) ?: ['verified_count'=>0,'views'=>0,'is_news'=>0];
  echo json_encode([
    'status' => 'error',
    'message' => 'Bu bilgi notuna  zaten doğruluk onayı verdiniz.',
    'verified_count' => (int)$row['verified_count'],
    'views' => (int)$row['views'],
    'is_news' => (bool)$row['is_news']
  ]);
  exit;
}

// Kayıt ekle
$ins = $pdo->prepare("INSERT INTO note_verifications (note_id, user_ip) VALUES (?, ?)");
$ins->execute([$note_id, $user_ip]);

// Yeni toplam doğrulama
$cnt = $pdo->prepare("SELECT COUNT(*) FROM note_verifications WHERE note_id = ?");
$cnt->execute([$note_id]);
$verified_count = (int)$cnt->fetchColumn();

// Haber eşiği
$is_news = ($verified_count >= 10) ? 1 : 0;

// notes güncelle
$upd = $pdo->prepare("UPDATE notes SET verified_count = ?, is_news = ? WHERE id = ?");
$upd->execute([$verified_count, $is_news, $note_id]);

// Güncel veriyi döndür
$sel = $pdo->prepare("SELECT verified_count, views, is_news FROM notes WHERE id = ?");
$sel->execute([$note_id]);
$row = $sel->fetch(PDO::FETCH_ASSOC) ?: ['verified_count'=>0,'views'=>0,'is_news'=>0];

echo json_encode([
  'status' => 'success',
  'verified_count' => (int)$row['verified_count'],
  'views' => (int)$row['views'],
  'is_news' => (bool)$row['is_news']
]);

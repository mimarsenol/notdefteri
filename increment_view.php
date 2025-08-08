<?php
require 'config.php';

$note_id = $_POST['note_id'] ?? 0;
if ($note_id) {
    $pdo->prepare("UPDATE notes SET views = views + 1 WHERE id = ?")->execute([$note_id]);
}

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $city = trim($_POST["city"]);
    $note = trim($_POST["note"]);

    if (!empty($note) && !empty($city)) {
        $timestamp = date("Y-m-d H:i:s");
        $entry = "🗓️ [$timestamp] 📍$city\n$note\n\n";

        $old = file_exists("notes.txt") ? file_get_contents("notes.txt") : "";
        file_put_contents("notes.txt", $entry . $old);
    }

    header("Location: index.php");
    exit;
}
?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $city = trim($_POST["city"]);
    $note = trim($_POST["note"]);

    if (!empty($note) && !empty($city) && !empty($username)) {
        $timestamp = date("Y-m-d H:i:s");
        $entry = "🗓️ [$timestamp] 📍$city 👤 $username\n$note\n\n";

        $old = file_exists("notes.txt") ? file_get_contents("notes.txt") : "";
        file_put_contents("notes.txt", $entry . $old);
    }

    header("Location: index.php");
    exit;
}
?>

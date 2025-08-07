<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $note = trim($_POST["note"]);
    if (!empty($note)) {
        $date = date("Y-m-d H:i:s");
        $noteLine = "$date - $note\n";
        file_put_contents("notes.txt", $noteLine, FILE_APPEND);
    }
}
header("Location: index.php");
exit;

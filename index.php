<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Mini Not Defteri</title>
</head>
<body>
    <h1>Mini Not Defteri</h1>
    <form action="save.php" method="post">
        <textarea name="note" rows="5" cols="40" placeholder="Notunu yaz..."></textarea><br>
        <button type="submit">Kaydet</button>
    </form>

    <h2>Kayıtlı Notlar:</h2>
    <div style="background: #f0f0f0; padding: 10px;">
        <?php
        if (file_exists("notes.txt")) {
            echo nl2br(file_get_contents("notes.txt"));
        } else {
            echo "Henüz not yok.";
        }
        ?>
    </div>
</body>
</html>

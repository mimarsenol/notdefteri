<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Türkiye'de Neler Oluyor!</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .not-defteri {
            max-width: 750px;
            margin: 40px auto;
            padding: 30px;
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }
        .note-block {
            background: #f1f1f1;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
            white-space: pre-wrap;
        }
    </style>
</head>
<body>

<div class="container not-defteri">
    <h1 class="text-center mb-4">🇹🇷 Türkiye'de Neler Oluyor!</h1>

    <!-- Not Ekleme Formu -->
    <form action="save.php" method="post" class="mb-5">
        <div class="mb-3">
            <label for="username" class="form-label">Adınız (veya rumuz):</label>
            <input type="text" name="username" id="username" class="form-control" required maxlength="30">
        </div>

        <div class="mb-3">
            <label for="city" class="form-label">Şehir Seç:</label>
            <select class="form-select" name="city" id="city" required>
                <option value="">Şehir seçiniz</option>
                <?php
                $cities = ["Adana", "Ankara", "Antalya", "Bursa", "Diyarbakır", "Erzurum", "Eskişehir", "Gaziantep", "İstanbul", "İzmir", "Konya", "Sakarya", "Trabzon", "Van"];
                foreach ($cities as $city) {
                    echo "<option value=\"$city\">$city</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <textarea name="note" rows="4" class="form-control" placeholder="Ne gözlemledin, ne düşünüyorsun?" required></textarea>
        </div>

        <div class="text-end">
            <button type="submit" class="btn btn-danger">Kaydet</button>
        </div>
    </form>

    <!-- Şehir Filtreleme -->
    <form method="get" class="mb-4">
        <label for="filter" class="form-label">🔎 Sadece bu şehirdeki notları göster:</label>
        <select class="form-select" name="filter" id="filter" onchange="this.form.submit()">
            <option value="">Tümü</option>
            <?php
            foreach ($cities as $city) {
                $selected = (isset($_GET['filter']) && $_GET['filter'] === $city) ? 'selected' : '';
                echo "<option value=\"$city\" $selected>$city</option>";
            }
            ?>
        </select>
    </form>

    <!-- Notları Göster -->
    <h4 class="mb-3">📌 Son Notlar:</h4>
    <?php
    if (file_exists("notes.txt")) {
        $notes = explode("\n\n", file_get_contents("notes.txt"));
        $filterCity = isset($_GET['filter']) ? $_GET['filter'] : '';

        $found = false;
        foreach ($notes as $noteBlock) {
            $noteBlock = trim($noteBlock);
            if (!empty($noteBlock)) {
                if ($filterCity === '' || strpos($noteBlock, $filterCity) !== false) {
                    echo "<div class='note-block'>" . nl2br(htmlspecialchars($noteBlock)) . "</div>";
                    $found = true;
                }
            }
        }

        if (!$found) {
            echo "<div class='alert alert-warning'>Seçilen şehirde henüz bir not bulunmamaktadır.</div>";
        }
    } else {
        echo "<div class='alert alert-info'>Henüz not yok.</div>";
    }
    ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

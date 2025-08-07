<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <title>Tedapp – Türkiye'de Neler Oluyor?</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #063648;
      color: #ffffff;
      font-family: 'Segoe UI', sans-serif;
    }
    .navbar {
      background-color: #063648;
    }
    .card {
      background-color: #ffffffff;
      border: none;
      color: #000000ff;
      border-radius: 15px;
      margin-bottom: 20px;
    }
    .card img {
      border-radius: 10px;
      max-height: 300px;
      object-fit: cover;
    }
    .form-control, .form-select {
      background-color: #e0f7fa;
      color: #063648;
    }
    .form-control::placeholder {
      color: #5e7c85;
    }
    .btn-danger {
      background-color: #E63946;
      border: none;
    }
    .btn-danger:hover {
      background-color: #c62839;
    }
    .note-meta {
      font-size: 14px;
      opacity: 0.8;
      margin-bottom: 8px;
    }
    .reaction-bar {
      margin-top: 10px;
      font-size: 16px;
    }
    .reaction-bar span {
      margin-right: 20px;
      cursor: pointer;
      user-select: none;
    }
  </style>
</head>
<body>

<!-- 🔹 Navbar -->
<nav class="navbar navbar-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#"> DNA (Merkeziyetsiz Haber Ajansı)</a>
    <a href="map.php" class="btn btn-outline-light">Haritada Gör</a>
  </div>
</nav>

<!-- 🔸 Ana İçerik -->
<div class="container py-5">

  <!-- 🔘 Not Ekleme Formu -->
  <div class="card p-4 mb-5">
    <h4 class="mb-3">📥 Yeni Not Ekle</h4>
    <form action="save.php" method="post" enctype="multipart/form-data">
      <div class="mb-3">
        <label for="username" class="form-label">Adınız (veya rumuz):</label>
        <input type="text" name="username" id="username" class="form-control" required maxlength="30">
      </div>

      <div class="mb-3">
        <label for="city" class="form-label">Şehir Seç:</label>
        <select class="form-select" name="city" id="city" required>
          <option value="">Şehir seçiniz</option>
          <?php
          $cities = [
            "Adana", "Adıyaman", "Afyonkarahisar", "Ağrı", "Amasya", "Ankara", "Antalya", "Artvin", "Aydın", "Balıkesir",
            "Bilecik", "Bingöl", "Bitlis", "Bolu", "Burdur", "Bursa", "Çanakkale", "Çankırı", "Çorum", "Denizli",
            "Diyarbakır", "Edirne", "Elazığ", "Erzincan", "Erzurum", "Eskişehir", "Gaziantep", "Giresun", "Gümüşhane", "Hakkari",
            "Hatay", "Isparta", "Mersin", "İstanbul", "İzmir", "Kars", "Kastamonu", "Kayseri", "Kırklareli", "Kırşehir",
            "Kocaeli", "Konya", "Kütahya", "Malatya", "Manisa", "Kahramanmaraş", "Mardin", "Muğla", "Muş", "Nevşehir",
            "Niğde", "Ordu", "Rize", "Sakarya", "Samsun", "Siirt", "Sinop", "Sivas", "Tekirdağ", "Tokat",
            "Trabzon", "Tunceli", "Şanlıurfa", "Uşak", "Van", "Yozgat", "Zonguldak", "Aksaray", "Bayburt", "Karaman",
            "Kırıkkale", "Batman", "Şırnak", "Bartın", "Ardahan", "Iğdır", "Yalova", "Karabük", "Kilis", "Osmaniye", "Düzce"
          ];
          foreach ($cities as $city) {
            echo "<option value=\"$city\">$city</option>";
          }
          ?>
        </select>
      </div>

      <div class="mb-3">
        <textarea name="note" rows="3" class="form-control" placeholder="Gözlemin nedir?" required></textarea>
      </div>

      <div class="mb-3">
        <label for="photo" class="form-label">Fotoğraf (opsiyonel):</label>
        <input type="file" name="photo" id="photo" accept="image/*" class="form-control">
      </div>

      <div class="text-end">
        <button type="submit" class="btn btn-danger px-4">Gönder</button>
      </div>
    </form>
  </div>

  <!-- 🔎 Filtre -->
  <form method="get" class="mb-4">
    <label for="filter" class="form-label">Şehre göre filtrele:</label>
    <select class="form-select" name="filter" id="filter" onchange="this.form.submit()">
      <option value="">Tümü</option>
      <?php foreach ($cities as $city): ?>
        <option value="<?= $city ?>" <?= (isset($_GET['filter']) && $_GET['filter'] === $city) ? 'selected' : '' ?>>
          <?= $city ?>
        </option>
      <?php endforeach; ?>
    </select>
  </form>

  <!-- 🗂️ Notlar -->
  <?php
  $filterCity = $_GET['filter'] ?? '';
  $query = "SELECT * FROM notes";
  $params = [];

  if ($filterCity) {
    $query .= " WHERE city = ?";
    $params[] = $filterCity;
  }

  $query .= " ORDER BY created_at DESC";
  $stmt = $pdo->prepare($query);
  $stmt->execute($params);
  $notes = $stmt->fetchAll(PDO::FETCH_ASSOC);
  ?>

  <?php if ($notes): foreach ($notes as $note): ?>
    <div class="card p-3">
      <div class="note-meta">
        🕒 <?= htmlspecialchars($note['created_at']) ?> | 📍 <?= htmlspecialchars($note['city']) ?> | 👤 <?= htmlspecialchars($note['username']) ?>
      </div>
      <div><?= nl2br(htmlspecialchars($note['note'])) ?></div>
      <?php if ($note['photo']): ?>
        <img src="uploads/<?= htmlspecialchars($note['photo']) ?>" alt="Not fotoğrafı" class="mt-3 w-100">
      <?php endif; ?>
      <div class="reaction-bar">
        <span>❤️</span>
        <span>💬</span>
      </div>
    </div>
  <?php endforeach; else: ?>
    <div class="alert alert-light text-center">Henüz not yok.</div>
  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

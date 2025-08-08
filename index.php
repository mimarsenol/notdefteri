<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <title>Tedapp – Türkiye'de Neler Oluyor?</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Highcharts Maps -->
  <script src="https://code.highcharts.com/maps/highmaps.js"></script>
  <script src="https://code.highcharts.com/maps/modules/exporting.js"></script>
  <script src="https://code.highcharts.com/mapdata/countries/tr/tr-all.js"></script>

  <style>
    body {
      background-color: #063648;
      color: #ffffff;
      font-family: 'Segoe UI', sans-serif;
    }
    .navbar { background-color: #063648; }
    .card {
      background-color: #ffffff;
      border: none;
      color: #000000;
      border-radius: 15px;
      margin-bottom: 20px;
    }
    .card img {
      border-radius: 10px;
      object-fit: cover;
      max-width: 100%;
      height: auto;
    }
    .form-control, .form-select { background-color: #e0f7fa; color: #063648; }
    .btn-danger { background-color: #E63946; border: none; }
    .btn-danger:hover { background-color: #c62839; }
    .note-meta { font-size: 14px; opacity: 0.8; margin-bottom: 8px; }
    .reaction-bar { margin-top: 10px; font-size: 16px; }
    .reaction-bar span { margin-right: 20px; cursor: pointer; user-select: none; }
    #map-container {
      width: 100%;
      max-width: 1100px;
      height: 520px;
      margin: 30px auto 10px;
      background-color: #fffefeff;
      border-radius: 12px;
      box-shadow: 0 0 20px rgba(240,236,236,0.68);
    }
    .recent-banner {
      max-width: 1100px;
      margin: 0 auto 20px;
      padding: 6px 12px;
      font-size: 14px;
      background: rgba(255, 213, 79, 0.15);
      border: 1px solid rgba(255, 213, 79, 0.4);
      color: #ffe082;
      border-radius: 8px;
    }
    @media (max-width: 768px) {
      #map-container { height: 360px; }
      .navbar-brand { font-size: 16px; }
      .note-meta { font-size: 12px; }
      .reaction-bar span { font-size: 18px; margin-right: 12px; }
    }
  </style>
</head>
<body>

<nav class="navbar navbar-dark shadow-sm mb-3">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">DNA (Merkeziyetsiz Haber Ajansı)</a>
  </div>
</nav>

<div class="container">
  <div id="map-container"></div>
</div>
<div id="recent-banner" class="recent-banner" style="display:none;"></div>

<div class="container py-4">
  <div class="card p-4 mb-4">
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
            "Adana","Adıyaman","Afyonkarahisar","Ağrı","Amasya","Ankara","Antalya","Artvin","Aydın","Balıkesir",
            "Bilecik","Bingöl","Bitlis","Bolu","Burdur","Bursa","Çanakkale","Çankırı","Çorum","Denizli",
            "Diyarbakır","Edirne","Elazığ","Erzincan","Erzurum","Eskişehir","Gaziantep","Giresun","Gümüşhane","Hakkâri",
            "Hatay","Isparta","Mersin","İstanbul","İzmir","Kars","Kastamonu","Kayseri","Kırklareli","Kırşehir",
            "Kocaeli","Konya","Kütahya","Malatya","Manisa","Kahramanmaraş","Mardin","Muğla","Muş","Nevşehir",
            "Niğde","Ordu","Rize","Sakarya","Samsun","Siirt","Sinop","Sivas","Tekirdağ","Tokat",
            "Trabzon","Tunceli","Şanlıurfa","Uşak","Van","Yozgat","Zonguldak","Aksaray","Bayburt","Karaman",
            "Kırıkkale","Batman","Şırnak","Bartın","Ardahan","Iğdır","Yalova","Karabük","Kilis","Osmaniye","Düzce"
          ];
          foreach ($cities as $c) echo "<option value=\"$c\">$c</option>";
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

  <form method="get" class="mb-3">
    <label for="filter" class="form-label">Şehre göre filtrele:</label>
    <select class="form-select" name="filter" id="filter" onchange="this.form.submit()">
      <option value="">Tümü</option>
      <?php foreach ($cities as $c): ?>
        <option value="<?= $c ?>" <?= (isset($_GET['filter']) && $_GET['filter'] === $c) ? 'selected' : '' ?>><?= $c ?></option>
      <?php endforeach; ?>
    </select>
  </form>

  <?php
    $filterCity = $_GET['filter'] ?? '';
    $sql = "SELECT * FROM notes";
    $params = [];
    if ($filterCity) { $sql .= " WHERE city = ?"; $params[] = $filterCity; }
    $sql .= " ORDER BY created_at DESC";
    $st = $pdo->prepare($sql); $st->execute($params);
    $notes = $st->fetchAll(PDO::FETCH_ASSOC);
  ?>

  <?php if ($notes): foreach ($notes as $note): ?>
    <div class="card p-3" id="note-<?= (int)$note['id'] ?>">
      <div class="note-meta">
        🕒 <?= htmlspecialchars($note['created_at']) ?>
        | 📍 <?= htmlspecialchars($note['city']) ?>
        | 👤 <?= htmlspecialchars($note['username']) ?>
        <?php if (!empty($note['is_news'])): ?>
          | 📰 <span class="badge bg-success">Haber</span>
        <?php endif; ?>
      </div>
      <div><?= nl2br(htmlspecialchars($note['note'])) ?></div>
      <?php if (!empty($note['photo'])): ?>
        <img src="uploads/<?= htmlspecialchars($note['photo']) ?>" alt="Not fotoğrafı" class="mt-3">
      <?php endif; ?>
      <div class="reaction-bar">
        <span onclick="verifyNote(<?= (int)$note['id'] ?>)">✅ Doğruluk Onayı Ver</span>
        <span>❤️</span>
        <span>💬</span>
      </div>
      <div class="mt-2 text-muted" id="verify-count-<?= (int)$note['id'] ?>">
        🔁 Doğruluk Onayı: <?= (int)$note['verified_count'] ?> | 👁️ Okunma: <?= (int)$note['views'] ?>
      </div>
    </div>
  <?php endforeach; else: ?>
    <div class="alert alert-light text-center">Henüz not yok.</div>
  <?php endif; ?>
</div>

<script>
fetch('data.php')
  .then(r => r.json())
  .then(({ cities, alerts }) => {
    const banner = document.getElementById('recent-banner');
    if (alerts && alerts.length) {
      banner.style.display = 'block';
      banner.textContent = '⚠ Son 1 saatte hareket var: ' + alerts.map(a => a.name).join(', ');
    }

    const chart = Highcharts.mapChart('map-container', {
      chart: {
        map: 'countries/tr/tr-all',
        backgroundColor: '#063648'
      },
      title: { text: '📍 Türkiye Not Yoğunluk Haritası', style: { color: '#ffffff' } },
      credits: { enabled: false },
      legend: { itemStyle: { color: '#ffffff' } },
      colorAxis: {
        min: 0,
        stops: [[0, '#E0F7FA'], [0.5, '#4DD0E1'], [1, '#E63946']]
      },
      mapNavigation: { enabled: true },
      series: [
        {
          type: 'map',
          data: cities,
          keys: ['name','value'],
          joinBy: 'name',
          name: 'Not Sayısı',
          states: { hover: { color: '#FFD54F' } },
          dataLabels: {
            enabled: true,
            format: '{point.name}<br><b>{point.value}</b>',
            style: { fontSize: '11px', fontWeight: 'bold', color: '#000000' }
          },
          tooltip: { pointFormat: '{point.name}<br>Not sayısı: <b>{point.value}</b>' }
        },
        {
          id: 'alerts-series',
          type: 'mappoint',
          name: 'Son 1 Saat',
          data: alerts.map(a => ({ name: a.name, lat: a.lat, lon: a.lon })),
          marker: {
            radius: 6,
            fillColor: '#ff1744',
            lineColor: '#fff',
            lineWidth: 1,
            symbol: 'circle'
          },
          tooltip: { pointFormat: '⚠ {point.name}<br>Son 1 saatte giriş var' },
          events: {
            afterAnimate: function () {
              this.points.forEach(p => addPulse(chart, p));
            }
          }
        }
      ]
    });

    function addPulse(chart, point) {
      if (point.pulse) return;
      const x = chart.plotLeft + point.plotX;
      const y = chart.plotTop + point.plotY;

      const base = chart.renderer.circle(x, y, 10).attr({
        fill: 'rgba(255,23,68,0.30)',
        zIndex: 5
      }).add();

      const ring = chart.renderer.circle(x, y, 10).attr({
        stroke: 'rgba(255,23,68,0.9)',
        'stroke-width': 2,
        zIndex: 5
      }).add();

      function animateRing() {
        ring.animate({ r: 28, opacity: 0 }, { duration: 1200, complete: () => {
          ring.attr({ r: 10, opacity: 1 });
          animateRing();
        }});
      }
      animateRing();

      point.pulse = { base, ring };
    }
  });

function verifyNote(noteId) {
  fetch('verify.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: 'note_id=' + encodeURIComponent(noteId)
  })
  .then(r => r.json())
  .then(data => {
    if (data.status === 'success') {
      const el = document.getElementById('verify-count-' + noteId);
      el.textContent = `🔁 Doğruluk Onayı: ${data.verified_count} | 👁️ Okunma: ${data.views}`;
      if (data.is_news) {
        const meta = document.querySelector('#note-' + noteId + ' .note-meta');
        if (meta && !meta.innerHTML.includes('Haber')) {
          meta.innerHTML += ' | 📰 <span class="badge bg-success">Haber</span>';
        }
      }
    } else {
      alert(data.message || 'İşlem gerçekleştirilemedi.');
    }
  })
  .catch(() => alert('Bağlantı hatası.'));
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

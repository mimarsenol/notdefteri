<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <title>📍 Türkiye'de Not Yoğunluğu</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script src="https://code.highcharts.com/maps/highmaps.js"></script>
  <script src="https://code.highcharts.com/maps/modules/exporting.js"></script>
  <script src="https://code.highcharts.com/mapdata/countries/tr/tr-all.js"></script>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f2f2f2;
      margin: 0;
      padding: 0;
    }

    h2 {
      text-align: center;
      margin: 30px 0 10px;
    }

    #container {
      width: 100%;
      max-width: 1100px;
      height: 700px;
      margin: 0 auto;
      background-color: white;
      border-radius: 12px;
      box-shadow: 0 0 20px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

<h2>📍 Türkiye'de Not Sayıları</h2>
<div id="container"></div>

<script>
fetch('data.php')
  .then(res => res.json())
  .then(data => {
    const cityData = data.cities || [];
    const alertData = data.alerts || [];

    Highcharts.mapChart('container', {
      chart: {
        map: 'countries/tr/tr-all'
      },
      title: {
        text: ''
      },
      colorAxis: {
        min: 0,
        stops: [
          [0, '#E0F7FA'],
          [0.5, '#4DD0E1'],
          [1, '#006064']
        ]
      },
      series: [
        {
          data: cityData,
          keys: ['name', 'value'],
          joinBy: 'name',
          name: 'Not Sayısı',
          states: {
            hover: {
              color: '#FFD54F'
            }
          },
          dataLabels: {
            enabled: true,
            format: '{point.name}<br><b>{point.value}</b>',
            style: {
              fontSize: '11px',
              fontWeight: 'bold'
            }
          },
          tooltip: {
            pointFormat: '{point.name}<br>Not sayısı: <b>{point.value}</b>'
          }
        },
        {
          type: 'mappoint',
          name: 'Yeni Bildirim',
          color: 'red',
          data: alertData.map(city => ({
            name: city.name,
            marker: {
              text: 'url(../alarm.png)',
              width: 24,
              height: 24
            }
          })),
          tooltip: {
            pointFormat: '🔔 {point.name}: <b>Son 1 saatte yeni not girildi</b>'
          }
        }
      ]
    });
  });
</script>

</body>
</html>

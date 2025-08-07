<?php
require 'config.php';

function normalizeCity($city) {
    $city = mb_strtolower(trim($city), 'UTF-8');
    $replacements = ['i̇'=>'i','ç'=>'c','ş'=>'s','ğ'=>'g','ü'=>'u','ö'=>'o','ı'=>'i'];
    return strtr($city, $replacements);
}

// Şehir harita isimleri + koordinatları (tam liste)
$cityMap = [
    'adana'=>['name'=>'Adana','lat'=>37.0,'lon'=>35.3213],
    'adiyaman'=>['name'=>'Adıyaman','lat'=>37.7648,'lon'=>38.2786],
    'afyonkarahisar'=>['name'=>'Afyonkarahisar','lat'=>38.7569,'lon'=>30.5387],
    'agri'=>['name'=>'Ağrı','lat'=>39.7191,'lon'=>43.0503],
    'amasya'=>['name'=>'Amasya','lat'=>40.6539,'lon'=>35.833],
    'ankara'=>['name'=>'Ankara','lat'=>39.9208,'lon'=>32.8541],
    'antalya'=>['name'=>'Antalya','lat'=>36.8841,'lon'=>30.7056],
    'artvin'=>['name'=>'Artvin','lat'=>41.1828,'lon'=>41.8183],
    'aydin'=>['name'=>'Aydın','lat'=>37.845,'lon'=>27.8396],
    'balikesir'=>['name'=>'Balıkesir','lat'=>39.6484,'lon'=>27.8826],
    'bilecik'=>['name'=>'Bilecik','lat'=>40.1425,'lon'=>29.9793],
    'bingol'=>['name'=>'Bingöl','lat'=>38.8845,'lon'=>40.4939],
    'bitlis'=>['name'=>'Bitlis','lat'=>38.4011,'lon'=>42.1099],
    'bolu'=>['name'=>'Bolu','lat'=>40.576,'lon'=>31.5788],
    'burdur'=>['name'=>'Burdur','lat'=>37.7203,'lon'=>30.2908],
    'bursa'=>['name'=>'Bursa','lat'=>40.1828,'lon'=>29.0663],
    'canakkale'=>['name'=>'Çanakkale','lat'=>40.1467,'lon'=>26.4086],
    'cankiri'=>['name'=>'Çankırı','lat'=>40.6013,'lon'=>33.6134],
    'corum'=>['name'=>'Çorum','lat'=>40.5506,'lon'=>34.9556],
    'denizli'=>['name'=>'Denizli','lat'=>37.7833,'lon'=>29.0967],
    'diyarbakir'=>['name'=>'Diyarbakır','lat'=>37.9144,'lon'=>40.2306],
    'edirne'=>['name'=>'Edirne','lat'=>41.6818,'lon'=>26.5623],
    'elazig'=>['name'=>'Elazığ','lat'=>38.6743,'lon'=>39.222],
    'erzincan'=>['name'=>'Erzincan','lat'=>39.75,'lon'=>39.5],
    'erzurum'=>['name'=>'Erzurum','lat'=>39.9057,'lon'=>41.2658],
    'eskisehir'=>['name'=>'Eskişehir','lat'=>39.7767,'lon'=>30.5206],
    'gaziantep'=>['name'=>'Gaziantep','lat'=>37.0662,'lon'=>37.3833],
    'giresun'=>['name'=>'Giresun','lat'=>40.9128,'lon'=>38.3895],
    'gumushane'=>['name'=>'Gümüşhane','lat'=>40.4603,'lon'=>39.4817],
    'hakkari'=>['name'=>'Hakkâri','lat'=>37.5733,'lon'=>43.7408],
    'hatay'=>['name'=>'Hatay','lat'=>36.2,'lon'=>36.16],
    'isparta'=>['name'=>'Isparta','lat'=>37.7648,'lon'=>30.5566],
    'mersin'=>['name'=>'Mersin','lat'=>36.7992,'lon'=>34.6415],
    'istanbul'=>['name'=>'İstanbul','lat'=>41.0082,'lon'=>28.9784],
    'izmir'=>['name'=>'İzmir','lat'=>38.4192,'lon'=>27.1287],
    'kars'=>['name'=>'Kars','lat'=>40.6,'lon'=>43.1],
    'kastamonu'=>['name'=>'Kastamonu','lat'=>41.3887,'lon'=>33.7827],
    'kayseri'=>['name'=>'Kayseri','lat'=>38.7312,'lon'=>35.4787],
    'kirklareli'=>['name'=>'Kırklareli','lat'=>41.7351,'lon'=>27.2252],
    'kirsehir'=>['name'=>'Kırşehir','lat'=>39.1458,'lon'=>34.1604],
    'kocaeli'=>['name'=>'Kocaeli','lat'=>40.7654,'lon'=>29.9406],
    'konya'=>['name'=>'Konya','lat'=>37.8746,'lon'=>32.4932],
    'kutahya'=>['name'=>'Kütahya','lat'=>39.4193,'lon'=>29.9857],
    'malatya'=>['name'=>'Malatya','lat'=>38.3552,'lon'=>38.3095],
    'manisa'=>['name'=>'Manisa','lat'=>38.612,'lon'=>27.4265],
    'kahramanmaras'=>['name'=>'Kahramanmaraş','lat'=>37.5735,'lon'=>36.9371],
    'mardin'=>['name'=>'Mardin','lat'=>37.3128,'lon'=>40.7436],
    'mugla'=>['name'=>'Muğla','lat'=>37.2153,'lon'=>28.3636],
    'mus'=>['name'=>'Muş','lat'=>38.9462,'lon'=>41.7539],
    'nevsehir'=>['name'=>'Nevşehir','lat'=>38.625,'lon'=>34.7122],
    'nigde'=>['name'=>'Niğde','lat'=>37.9667,'lon'=>34.6833],
    'ordu'=>['name'=>'Ordu','lat'=>40.9848,'lon'=>37.8789],
    'rize'=>['name'=>'Rize','lat'=>41.0201,'lon'=>40.5234],
    'sakarya'=>['name'=>'Sakarya','lat'=>40.6936,'lon'=>30.4358],
    'samsun'=>['name'=>'Samsun','lat'=>41.2867,'lon'=>36.33],
    'siirt'=>['name'=>'Siirt','lat'=>37.9333,'lon'=>41.95],
    'sinop'=>['name'=>'Sinop','lat'=>42.0262,'lon'=>35.1511],
    'sivas'=>['name'=>'Sivas','lat'=>39.7484,'lon'=>37.0179],
    'tekirdag'=>['name'=>'Tekirdağ','lat'=>40.978,'lon'=>27.511],
    'tokat'=>['name'=>'Tokat','lat'=>40.3167,'lon'=>36.55],
    'trabzon'=>['name'=>'Trabzon','lat'=>41.0015,'lon'=>39.7178],
    'tunceli'=>['name'=>'Tunceli','lat'=>39.1081,'lon'=>39.5484],
    'sanliurfa'=>['name'=>'Şanlıurfa','lat'=>37.1674,'lon'=>38.7955],
    'usak'=>['name'=>'Uşak','lat'=>38.6823,'lon'=>29.4082],
    'van'=>['name'=>'Van','lat'=>38.4942,'lon'=>43.38],
    'yozgat'=>['name'=>'Yozgat','lat'=>39.8209,'lon'=>34.804],
    'zonguldak'=>['name'=>'Zonguldak','lat'=>41.4564,'lon'=>31.7987],
    'aksaray'=>['name'=>'Aksaray','lat'=>38.3726,'lon'=>34.0254],
    'bayburt'=>['name'=>'Bayburt','lat'=>40.2603,'lon'=>40.2289],
    'karaman'=>['name'=>'Karaman','lat'=>37.1759,'lon'=>33.2287],
    'kirikkale'=>['name'=>'Kırıkkale','lat'=>39.8468,'lon'=>33.5153],
    'batman'=>['name'=>'Batman','lat'=>37.8812,'lon'=>41.1351],
    'sirnak'=>['name'=>'Şırnak','lat'=>37.5164,'lon'=>42.461],
    'bartin'=>['name'=>'Bartın','lat'=>41.5811,'lon'=>32.461],
    'ardahan'=>['name'=>'Ardahan','lat'=>41.1105,'lon'=>42.7022],
    'igdir'=>['name'=>'Iğdır','lat'=>39.888,'lon'=>44.0048],
    'yalova'=>['name'=>'Yalova','lat'=>40.65,'lon'=>29.2667],
    'karabuk'=>['name'=>'Karabük','lat'=>41.2061,'lon'=>32.6204],
    'kilis'=>['name'=>'Kilis','lat'=>36.7167,'lon'=>37.1167],
    'osmaniye'=>['name'=>'Osmaniye','lat'=>37.0742,'lon'=>36.2468],
    'duzce'=>['name'=>'Düzce','lat'=>40.8438,'lon'=>31.1565]
];

// 🔹 Tüm şehirlerin not sayısı
$stmt = $pdo->query("SELECT city, COUNT(*) as total FROM notes GROUP BY city");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$cities = [];
foreach ($rows as $row) {
    $key = normalizeCity($row['city']);
    if (isset($cityMap[$key])) {
        $cities[] = [
            'name' => $cityMap[$key]['name'],
            'value' => (int)$row['total']
        ];
    }
}

// 🔸 Son 1 saatte girilen şehirler (alarm)
$stmt2 = $pdo->prepare("SELECT DISTINCT city FROM notes WHERE created_at >= NOW() - INTERVAL 1 HOUR");
$stmt2->execute();
$recentCities = $stmt2->fetchAll(PDO::FETCH_COLUMN);

$alerts = [];
foreach ($recentCities as $city) {
    $key = normalizeCity($city);
    if (isset($cityMap[$key])) {
        $alerts[] = [
            'name' => $cityMap[$key]['name'],
            'lat' => $cityMap[$key]['lat'],
            'lon' => $cityMap[$key]['lon']
        ];
    }
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'cities' => $cities,
    'alerts' => $alerts
], JSON_UNESCAPED_UNICODE);

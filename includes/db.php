<?php
require_once __DIR__ . '/config.php';
function db(): PDO {
    static $p = null;
    if (!$p) $p = new PDO('mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]);
    return $p;
}
function q(string $sql, array $a = []): PDOStatement { $s = db()->prepare($sql); $s->execute($a); return $s; }
function settings(): array {
    $o = [];
    foreach (q('SELECT k,v FROM settings') as $r) { $d = json_decode($r['v'], true); $o[$r['k']] = (json_last_error() === JSON_ERROR_NONE && is_array($d)) ? $d : $r['v']; }
    return $o;
}
function h($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// Everything the front-end needs (same shape the old config.js had).
function siteConfig(): array {
    $s = settings();
    $units = ['kg' => ['short' => 'kg', 'word' => 'Weight (kg)', 'step' => 0.5, 'min' => 1], 'item' => ['short' => 'item', 'word' => 'Items', 'step' => 1, 'min' => 1],
              'set' => ['short' => 'set', 'word' => 'Sets', 'step' => 1, 'min' => 1], 'panel' => ['short' => 'panel', 'word' => 'Panels', 'step' => 1, 'min' => 1]];
    $services = [];
    foreach (q('SELECT * FROM services WHERE active=1 ORDER BY sort_order,id') as $sv) {
        $opts = [];
        foreach (q('SELECT * FROM options WHERE service_id=? AND active=1 ORDER BY sort_order,id', [$sv['id']]) as $o)
            $opts[] = ['id' => $o['slug'], 'label' => $o['label'], 'price' => (float)$o['price'], 'unit' => $o['unit'], 'startingAt' => (bool)$o['starting_at']];
        if ($opts) $services[] = ['id' => $sv['slug'], 'name' => $sv['name'], 'icon' => $sv['icon'], 'description' => $sv['description'], 'options' => $opts];
    }
    $pins = []; foreach (q('SELECT * FROM pincodes ORDER BY pin') as $p) $pins[$p['pin']] = ['area' => $p['area'], 'fee' => (float)$p['fee']];
    $coupons = new stdClass();
    foreach (q('SELECT * FROM coupons WHERE active=1') as $c) { $d = ['type' => $c['type'], 'value' => (float)$c['value']]; if ($c['max_discount']) $d['maxDiscount'] = (float)$c['max_discount']; $coupons->{$c['code']} = $d; }
    $pol = []; foreach (q('SELECT * FROM policies ORDER BY sort_order') as $p) $pol[] = ['id' => $p['slug'], 'title' => $p['title'], 'body' => preg_split('/\n\s*\n/', trim($p['body']))];
    return ['brandName' => $s['brandName'], 'tagline' => $s['tagline'], 'referencePrefix' => $s['referencePrefix'], 'whatsappNumber' => $s['whatsappNumber'],
        'contactNumber' => $s['contactNumber'], 'email' => $s['email'], 'shopAddress' => $s['shopAddress'], 'openingHours' => $s['openingHours'], 'social' => $s['social'],
        'serviceAreaName' => $s['serviceAreaName'], 'pinCodes' => $pins ?: new stdClass(), 'defaultDeliveryFee' => (float)$s['defaultDeliveryFee'], 'minimumOrder' => (float)$s['minimumOrder'],
        'bookingWindowDays' => (int)$s['bookingWindowDays'], 'minLeadHours' => (int)$s['minLeadHours'], 'timeSlots' => $s['timeSlots'], 'deliveryOptions' => $s['deliveryOptions'],
        'coupons' => $coupons, 'showSamplePriceNotice' => $s['showSamplePriceNotice'] === '1', 'units' => $units, 'services' => $services, 'policies' => $pol];
}

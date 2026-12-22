<?php
// Saves an order. Prices are recalculated here from the database - the browser's totals are never trusted.
require_once __DIR__ . '/../includes/db.php';
header('Content-Type: application/json; charset=utf-8');
function fail(string $m, int $c = 422) { http_response_code($c); echo json_encode(['ok' => false, 'error' => $m]); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail('POST only', 405);
$in = json_decode(file_get_contents('php://input'), true);
if (!is_array($in)) fail('Bad request');
$S = siteConfig();
$name = trim(preg_replace('/\s+/', ' ', (string)($in['name'] ?? '')));
$mobile = preg_replace('/\D/', '', (string)($in['mobile'] ?? ''));
$address = trim((string)($in['address'] ?? '')); $area = trim((string)($in['area'] ?? '')); $pin = trim((string)($in['pin'] ?? ''));
$date = (string)($in['date'] ?? ''); $slotId = (string)($in['slot'] ?? ''); $delId = (string)($in['delivery'] ?? '');
$notes = trim((string)($in['notes'] ?? '')); $code = strtoupper(trim((string)($in['coupon'] ?? '')));
if (!preg_match('/^[\p{L}][\p{L}\s.\'-]{1,59}$/u', $name)) fail('Please enter a valid name.');
if (!preg_match('/^[6-9]\d{9}$/', $mobile)) fail('Please enter a valid mobile number.');
if (mb_strlen($address) < 10 || mb_strlen($area) < 2) fail('Please enter the full address and area.');
if (!isset($S['pinCodes'][$pin])) fail('PIN code is not in our service area.');
$d = DateTime::createFromFormat('Y-m-d', $date);
$today = new DateTime('today');
if (!$d || $d->format('Y-m-d') !== $date || $d < $today || $d > (clone $today)->modify('+' . $S['bookingWindowDays'] . ' days')) fail('Please choose a valid pickup date.');
$slot = current(array_filter($S['timeSlots'], fn($s) => $s['id'] === $slotId)) ?: fail('Please choose a time slot.');
$del = current(array_filter($S['deliveryOptions'], fn($o) => $o['id'] === $delId)) ?: fail('Please choose a delivery option.');
if (!empty($del['needsNote']) && mb_strlen($notes) < 10) fail('Please write the delivery address in the instructions.');

// Items: look up each option in the database and snap quantity to its unit step.
$opt = [];
foreach ($S['services'] as $sv) foreach ($sv['options'] as $o) $opt[$o['id']] = $o;
$lines = []; $subtotal = 0.0;
foreach ((array)($in['items'] ?? []) as $it) {
    if (!is_array($it)) continue;
    $o = $opt[$it['id'] ?? ''] ?? null; if (!$o) fail('A selected service is no longer available. Please reload the page.');
    $u = $S['units'][$o['unit']]; $qty = (float)($it['qty'] ?? 0);
    $qty = min(max(round($qty / $u['step']) * $u['step'], $u['min']), 999);
    $t = round($o['price'] * $qty, 2); $subtotal += $t;
    $lines[] = [$o['label'], $o['unit'], $qty, $o['price'], $t];
}
if (!$lines) fail('Your order is empty.');
$subtotal = round($subtotal, 2);
$minAdj = $subtotal < $S['minimumOrder'] ? round($S['minimumOrder'] - $subtotal, 2) : 0.0;
$items = $subtotal + $minAdj; $discount = 0.0;
$cp = $code !== '' ? ($S['coupons']->{$code} ?? null) : null;
if ($code && $cp) {
    $discount = $cp['type'] === 'percent' ? $items * $cp['value'] / 100 : $cp['value'];
    if (!empty($cp['maxDiscount'])) $discount = min($discount, $cp['maxDiscount']);
    $discount = round(min($discount, $items), 2);
} else $code = '';
$fee = (float)$S['pinCodes'][$pin]['fee'];
$total = round($items - $discount + $fee, 2);

$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
$pdo = db(); $pdo->beginTransaction();
try {
    for ($try = 0; $try < 5; $try++) {
        $ref = $S['referencePrefix'] . '-' . date('ymd') . '-' . substr(str_shuffle(str_repeat($chars, 4)), 0, 4);
        if (!q('SELECT 1 FROM orders WHERE ref=?', [$ref])->fetch()) break;
    }
    q('INSERT INTO orders (ref,name,mobile,address,area,pin,pickup_date,time_slot,delivery,notes,coupon,subtotal,min_adj,discount,fee,total) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
      [$ref, $name, $mobile, $address, $area, $pin, $date, $slot['label'], $del['label'], $notes, $code ?: null, $subtotal, $minAdj, $discount, $fee, $total]);
    $oid = $pdo->lastInsertId();
    foreach ($lines as $l) q('INSERT INTO order_items (order_id,label,unit,qty,price,line_total) VALUES (?,?,?,?,?,?)', array_merge([$oid], $l));
    $pdo->commit();
} catch (Throwable $e) { $pdo->rollBack(); fail('Could not save the order. Please try again.', 500); }
echo json_encode(['ok' => true, 'ref' => $ref, 'total' => $total]);

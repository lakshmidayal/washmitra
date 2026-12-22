<?php
require_once __DIR__ . '/../includes/db.php';
session_start();
$tabs = ['orders' => 'Orders', 'prices' => 'Prices', 'pins' => 'PIN codes', 'coupons' => 'Coupons', 'settings' => 'Settings'];
$statuses = ['new', 'confirmed', 'picked_up', 'processing', 'ready', 'delivered', 'cancelled'];
$msg = '';

if (isset($_GET['logout'])) { session_destroy(); header('Location: index.php'); exit; }
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));

// ---- login ----
if (empty($_SESSION['admin'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $u = q('SELECT * FROM admins WHERE username=?', [trim($_POST['username'] ?? '')])->fetch();
        if ($u && password_verify($_POST['password'] ?? '', $u['password_hash'])) { session_regenerate_id(true); $_SESSION['admin'] = $u['username']; header('Location: index.php'); exit; }
        $msg = 'Wrong username or password.';
    }
    ?><!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
    <body class="bg-light d-flex align-items-center" style="min-height:100vh"><form method="post" class="card p-4 mx-auto shadow-sm" style="width:340px">
    <h1 class="h5 mb-3">WashMitra Admin</h1><?php if ($msg) echo '<div class="alert alert-danger py-2">' . h($msg) . '</div>'; ?>
    <input class="form-control mb-2" name="username" placeholder="Username" required autofocus>
    <input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
    <button class="btn btn-success w-100">Log in</button></form></body></html><?php exit;
}

// ---- actions (POST + CSRF) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) die('Bad token');
    $a = $_POST['action'] ?? '';
    if ($a === 'status' && in_array($_POST['status'], $statuses, true)) q('UPDATE orders SET status=? WHERE id=?', [$_POST['status'], (int)$_POST['id']]);
    if ($a === 'price') q('UPDATE options SET label=?, price=?, unit=?, starting_at=?, active=? WHERE id=?', [trim($_POST['label']), (float)$_POST['price'], $_POST['unit'], isset($_POST['starting_at']) ? 1 : 0, isset($_POST['active']) ? 1 : 0, (int)$_POST['id']]);
    if ($a === 'price_add') {
        $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $_POST['label']), '-')) . '-' . substr(bin2hex(random_bytes(2)), 0, 4);
        q('INSERT INTO options (service_id,slug,label,price,unit,starting_at) VALUES (?,?,?,?,?,?)', [(int)$_POST['service_id'], $slug, trim($_POST['label']), (float)$_POST['price'], $_POST['unit'], isset($_POST['starting_at']) ? 1 : 0]);
    }
    if ($a === 'price_del') q('DELETE FROM options WHERE id=?', [(int)$_POST['id']]);
    if ($a === 'pin_save') q('REPLACE INTO pincodes (pin,area,fee) VALUES (?,?,?)', [preg_replace('/\D/', '', $_POST['pin']), trim($_POST['area']), (float)$_POST['fee']]);
    if ($a === 'pin_del') q('DELETE FROM pincodes WHERE pin=?', [$_POST['pin']]);
    if ($a === 'coupon_save') q('REPLACE INTO coupons (code,type,value,max_discount,active) VALUES (?,?,?,?,?)', [strtoupper(trim($_POST['code'])), $_POST['type'], (float)$_POST['value'], $_POST['max_discount'] !== '' ? (float)$_POST['max_discount'] : null, isset($_POST['active']) ? 1 : 0]);
    if ($a === 'coupon_del') q('DELETE FROM coupons WHERE code=?', [$_POST['code']]);
    if ($a === 'settings') {
        foreach ($_POST['s'] as $k => $v) {
            if (!preg_match('/^[A-Za-z]+$/', $k)) continue;
            if (in_array($k, ['openingHours', 'social', 'timeSlots', 'deliveryOptions']) && json_decode($v) === null) { $msg = "Invalid JSON in $k - not saved."; continue; }
            if ($k === 'whatsappNumber') $v = preg_replace('/\D/', '', $v);
            q('UPDATE settings SET v=? WHERE k=?', [$k === 'showSamplePriceNotice' ? ($v ? '1' : '0') : $v, $k]);
        }
        if (!empty($_POST['new_password']) && strlen($_POST['new_password']) >= 8) q('UPDATE admins SET password_hash=? WHERE username=?', [password_hash($_POST['new_password'], PASSWORD_DEFAULT), $_SESSION['admin']]);
        $msg = $msg ?: 'Saved.';
    }
    if (!$msg && $a !== '') $msg = 'Saved.';
    $_SESSION['flash'] = $msg; header('Location: index.php?t=' . urlencode($_GET['t'] ?? 'orders')); exit;
}
$t = isset($tabs[$_GET['t'] ?? '']) ? $_GET['t'] : 'orders';
$flash = $_SESSION['flash'] ?? ''; unset($_SESSION['flash']);
$csrf = '<input type="hidden" name="csrf" value="' . h($_SESSION['csrf']) . '">';
$units = ['kg', 'item', 'set', 'panel'];
function sel(array $opts, $cur, string $name): string { $o = ''; foreach ($opts as $v) $o .= '<option' . ($v === $cur ? ' selected' : '') . '>' . h($v) . '</option>'; return '<select name="' . $name . '" class="form-select form-select-sm">' . $o . '</select>'; }
?><!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>WashMitra Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="bg-light">
<nav class="navbar navbar-dark bg-dark mb-3"><div class="container-fluid"><span class="navbar-brand">WashMitra Admin</span>
<span><a class="btn btn-sm btn-outline-light" href="../" target="_blank">View site</a> <a class="btn btn-sm btn-outline-light" href="?logout=1">Log out</a></span></div></nav>
<div class="container-fluid">
<ul class="nav nav-pills mb-3"><?php foreach ($tabs as $k => $n) echo '<li class="nav-item"><a class="nav-link' . ($k === $t ? ' active' : '') . '" href="?t=' . $k . '">' . $n . '</a></li>'; ?></ul>
<?php if ($flash) echo '<div class="alert alert-info py-2">' . h($flash) . '</div>'; ?>

<?php if ($t === 'orders'):
    $f = $_GET['status'] ?? ''; $kw = trim($_GET['q'] ?? '');
    $rows = q('SELECT * FROM orders WHERE (? = "" OR status = ?) AND (? = "" OR ref LIKE ? OR name LIKE ? OR mobile LIKE ?) ORDER BY id DESC LIMIT 200', [$f, $f, $kw, "%$kw%", "%$kw%", "%$kw%"])->fetchAll(); ?>
  <form class="row g-2 mb-3"><input type="hidden" name="t" value="orders"><div class="col-auto"><input class="form-control form-control-sm" name="q" value="<?= h($kw) ?>" placeholder="Search ref / name / mobile"></div>
  <div class="col-auto"><select name="status" class="form-select form-select-sm"><option value="">All statuses</option><?php foreach ($statuses as $s) echo '<option value="' . $s . '"' . ($s === $f ? ' selected' : '') . '>' . $s . '</option>'; ?></select></div>
  <div class="col-auto"><button class="btn btn-sm btn-primary">Filter</button></div></form>
  <div class="table-responsive"><table class="table table-sm table-bordered bg-white align-middle"><thead class="table-light"><tr><th>Ref</th><th>Customer</th><th>Pickup</th><th>Items</th><th class="text-end">Total</th><th>Status</th></tr></thead><tbody>
  <?php foreach ($rows as $o): $it = q('SELECT * FROM order_items WHERE order_id=?', [$o['id']])->fetchAll(); ?>
    <tr><td><strong><?= h($o['ref']) ?></strong><br><small class="text-muted"><?= h($o['created_at']) ?></small></td>
    <td><?= h($o['name']) ?><br><a href="tel:<?= h($o['mobile']) ?>"><?= h($o['mobile']) ?></a><br><small><?= h($o['address']) ?>, <?= h($o['area']) ?> - <?= h($o['pin']) ?></small><?php if ($o['notes']) echo '<br><small class="text-danger">' . h($o['notes']) . '</small>'; ?></td>
    <td><?= h($o['pickup_date']) ?><br><small><?= h($o['time_slot']) ?></small><br><small><?= h($o['delivery']) ?></small></td>
    <td><small><?php foreach ($it as $i) echo h($i['label']) . ' &times; ' . (float)$i['qty'] . ' ' . h($i['unit']) . ' = ₹' . (float)$i['line_total'] . '<br>'; ?></small></td>
    <td class="text-end">₹<?= number_format((float)$o['total'], 2) ?><?php if ($o['coupon']) echo '<br><small>' . h($o['coupon']) . '</small>'; ?></td>
    <td><form method="post" class="d-flex gap-1"><?= $csrf ?><input type="hidden" name="action" value="status"><input type="hidden" name="id" value="<?= $o['id'] ?>"><?= sel($statuses, $o['status'], 'status') ?><button class="btn btn-sm btn-success">Set</button></form></td></tr>
  <?php endforeach; if (!$rows) echo '<tr><td colspan="6" class="text-center text-muted py-4">No orders yet.</td></tr>'; ?></tbody></table></div>

<?php elseif ($t === 'prices'): foreach (q('SELECT * FROM services ORDER BY sort_order,id') as $sv): ?>
  <div class="card mb-3"><div class="card-header fw-semibold"><?= h($sv['name']) ?></div><div class="card-body p-2">
  <?php foreach (q('SELECT * FROM options WHERE service_id=? ORDER BY sort_order,id', [$sv['id']]) as $o): ?>
    <form method="post" class="row g-1 mb-1 align-items-center"><?= $csrf ?><input type="hidden" name="action" value="price"><input type="hidden" name="id" value="<?= $o['id'] ?>">
    <div class="col-md-5"><input class="form-control form-control-sm" name="label" value="<?= h($o['label']) ?>"></div>
    <div class="col-4 col-md-1"><input class="form-control form-control-sm" type="number" step="0.01" name="price" value="<?= h($o['price']) ?>"></div>
    <div class="col-4 col-md-1"><?= sel($units, $o['unit'], 'unit') ?></div>
    <div class="col-auto"><label class="small"><input type="checkbox" name="starting_at" <?= $o['starting_at'] ? 'checked' : '' ?>> starting</label></div>
    <div class="col-auto"><label class="small"><input type="checkbox" name="active" <?= $o['active'] ? 'checked' : '' ?>> shown</label></div>
    <div class="col-auto"><button class="btn btn-sm btn-success">Save</button>
    <button class="btn btn-sm btn-outline-danger" name="action" value="price_del" onclick="return confirm('Delete this price?')">Delete</button></div></form>
  <?php endforeach; ?>
    <form method="post" class="row g-1 mt-2 pt-2 border-top align-items-center"><?= $csrf ?><input type="hidden" name="action" value="price_add"><input type="hidden" name="service_id" value="<?= $sv['id'] ?>">
    <div class="col-md-5"><input class="form-control form-control-sm" name="label" placeholder="New item, e.g. Jacket - Dry Cleaning" required></div>
    <div class="col-4 col-md-1"><input class="form-control form-control-sm" type="number" step="0.01" name="price" placeholder="₹" required></div>
    <div class="col-4 col-md-1"><?= sel($units, 'item', 'unit') ?></div>
    <div class="col-auto"><label class="small"><input type="checkbox" name="starting_at"> starting</label></div><div class="col-auto"><button class="btn btn-sm btn-primary">Add</button></div></form>
  </div></div>
<?php endforeach; ?>

<?php elseif ($t === 'pins'): ?>
  <div class="card card-body p-2">
  <?php foreach (array_merge(q('SELECT * FROM pincodes ORDER BY pin')->fetchAll(), [['pin' => '', 'area' => '', 'fee' => 0]]) as $p): $new = $p['pin'] === ''; ?>
    <form method="post" class="row g-1 mb-1 align-items-center"><?= $csrf ?><input type="hidden" name="action" value="pin_save">
    <div class="col-4 col-md-1"><input class="form-control form-control-sm" name="pin" maxlength="6" value="<?= h($p['pin']) ?>" <?= $new ? 'placeholder="New PIN" required' : 'readonly' ?>></div>
    <div class="col-12 col-md-7"><input class="form-control form-control-sm" name="area" value="<?= h($p['area']) ?>" placeholder="Areas covered" required></div>
    <div class="col-4 col-md-1"><input class="form-control form-control-sm" type="number" step="0.01" name="fee" value="<?= h($p['fee']) ?>" title="Fee in ₹"></div>
    <div class="col-auto"><button class="btn btn-sm btn-success"><?= $new ? 'Add' : 'Save' ?></button>
    <?php if (!$new): ?><button class="btn btn-sm btn-outline-danger" name="action" value="pin_del" onclick="return confirm('Delete this PIN code?')">Delete</button><?php endif; ?></div></form>
  <?php endforeach; ?></div>

<?php elseif ($t === 'coupons'): ?>
  <p class="text-muted small">Codes are re-checked on the server for every order, but active codes are visible in the website source, so do not use secret codes.</p>
  <div class="card card-body p-2">
  <?php foreach (array_merge(q('SELECT * FROM coupons')->fetchAll(), [['code' => '', 'type' => 'percent', 'value' => '', 'max_discount' => '', 'active' => 1]]) as $c): $new = $c['code'] === ''; ?>
    <form method="post" class="row g-1 mb-1 align-items-center"><?= $csrf ?><input type="hidden" name="action" value="coupon_save">
    <div class="col-4 col-md-2"><input class="form-control form-control-sm text-uppercase" name="code" value="<?= h($c['code']) ?>" <?= $new ? 'placeholder="NEW CODE" required' : 'readonly' ?>></div>
    <div class="col-4 col-md-1"><?= sel(['percent', 'flat'], $c['type'], 'type') ?></div>
    <div class="col-4 col-md-1"><input class="form-control form-control-sm" type="number" step="0.01" name="value" value="<?= h($c['value']) ?>" placeholder="Value" required></div>
    <div class="col-4 col-md-2"><input class="form-control form-control-sm" type="number" step="0.01" name="max_discount" value="<?= h($c['max_discount']) ?>" placeholder="Max discount ₹"></div>
    <div class="col-auto"><label class="small"><input type="checkbox" name="active" <?= $c['active'] ? 'checked' : '' ?>> active</label></div>
    <div class="col-auto"><button class="btn btn-sm btn-success"><?= $new ? 'Add' : 'Save' ?></button>
    <?php if (!$new): ?><button class="btn btn-sm btn-outline-danger" name="action" value="coupon_del" onclick="return confirm('Delete this coupon?')">Delete</button><?php endif; ?></div></form>
  <?php endforeach; ?></div>

<?php else: $S = q('SELECT k,v FROM settings ORDER BY k')->fetchAll(PDO::FETCH_KEY_PAIR); ?>
  <form method="post" class="card card-body"><?= $csrf ?><input type="hidden" name="action" value="settings"><div class="row g-3">
  <?php foreach ($S as $k => $v): $json = in_array($k, ['openingHours', 'social', 'timeSlots', 'deliveryOptions']); ?>
    <div class="<?= $json ? 'col-12' : 'col-md-6' ?>"><label class="form-label small fw-semibold mb-0"><?= h($k) ?><?= $k === 'whatsappNumber' ? ' (digits only, with country code e.g. 919810893219)' : '' ?></label>
    <?php if ($json): ?><textarea class="form-control form-control-sm font-monospace" rows="3" name="s[<?= h($k) ?>]"><?= h($v) ?></textarea>
    <?php elseif ($k === 'showSamplePriceNotice'): ?><select class="form-select form-select-sm" name="s[<?= h($k) ?>]"><option value="1" <?= $v === '1' ? 'selected' : '' ?>>Show</option><option value="0" <?= $v !== '1' ? 'selected' : '' ?>>Hide</option></select>
    <?php else: ?><input class="form-control form-control-sm" name="s[<?= h($k) ?>]" value="<?= h($v) ?>"><?php endif; ?></div>
  <?php endforeach; ?>
  <div class="col-md-6"><label class="form-label small fw-semibold mb-0">New admin password (min 8 characters, leave empty to keep)</label><input class="form-control form-control-sm" type="password" name="new_password" autocomplete="new-password"></div></div>
  <button class="btn btn-success mt-3 align-self-start">Save settings</button></form>
<?php endif; ?>
</div></body></html>

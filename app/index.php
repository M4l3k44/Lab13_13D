<?php
header('Content-Type: text/html; charset=utf-8');

function secret(string $name): string {
    $p = "/run/secrets/$name";
    return is_readable($p) ? trim((string) file_get_contents($p)) : '';
}

$host = 'mysql';
$db   = getenv('MYSQL_DATABASE') ?: 'lemp_app';
$user = secret('mysql_user');
$pass = secret('mysql_password');

$status = '';
$rows   = [];
$count  = 0;

try {
    $mysqli = new mysqli($host, $user, $pass, $db);
    if ($mysqli->connect_errno) {
        throw new RuntimeException($mysqli->connect_error);
    }
    $mysqli->query("INSERT INTO visits (note) VALUES ('odslona strony')");
    $count = (int) $mysqli->query("SELECT COUNT(*) c FROM visits")->fetch_assoc()['c'];
    $res = $mysqli->query("SELECT id, visited_at, note FROM visits ORDER BY id DESC LIMIT 5");
    while ($r = $res->fetch_assoc()) { $rows[] = $r; }
    $status = "OK - polaczono z baza '$db' jako '$user'";
    $mysqli->close();
} catch (Throwable $e) {
    $status = 'BLAD polaczenia z MySQL: ' . $e->getMessage();
}
?>
<!doctype html>
<html lang="pl">
<head><meta charset="utf-8"><title>LEMP - PAwChO lab13</title>
<style>
  body{font-family:system-ui,sans-serif;max-width:720px;margin:40px auto;padding:0 16px;color:#1b2a4a}
  .ok{color:#1a7f37}.err{color:#b3261e}
  table{border-collapse:collapse;width:100%;margin-top:12px}
  td,th{border:1px solid #ccd;padding:6px 10px;text-align:left}
  code{background:#eef;padding:2px 6px;border-radius:4px}
</style></head>
<body>
  <h1>Stack LEMP dziala</h1>
  <p>PHP: <code><?= PHP_VERSION ?></code> (PHP-FPM, serwowane przez Nginx)</p>
  <p class="<?= str_starts_with($status,'OK') ? 'ok' : 'err' ?>">
     Status bazy: <strong><?= htmlspecialchars($status) ?></strong></p>
  <?php if ($rows): ?>
    <p>Rekordow w tabeli <code>visits</code>: <strong><?= $count ?></strong></p>
    <table><tr><th>id</th><th>czas</th><th>notatka</th></tr>
      <?php foreach ($rows as $r): ?>
        <tr><td><?= (int)$r['id'] ?></td><td><?= htmlspecialchars($r['visited_at']) ?></td>
            <td><?= htmlspecialchars($r['note']) ?></td></tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>
</body></html>
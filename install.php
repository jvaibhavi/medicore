<?php
/**
 * MediCore HMS - one-click installer (pure PHP).
 * Open http://localhost/medicore/install.php once, then DELETE this file.
 * Reads the DB settings from config/db.php and imports sql/medicore.sql.
 */
$cfg = file_get_contents(__DIR__ . '/config/db.php');
function cfg_val($cfg, $key) {
    return preg_match("/define\(\s*'$key'\s*,\s*'([^']*)'\s*\)/", $cfg, $m) ? $m[1] : '';
}
$host = cfg_val($cfg, 'DB_HOST'); $user = cfg_val($cfg, 'DB_USER');
$pass = cfg_val($cfg, 'DB_PASS'); $name = cfg_val($cfg, 'DB_NAME');

$log = []; $ok = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    mysqli_report(MYSQLI_REPORT_OFF);
    $c = @new mysqli($host, $user, $pass);
    if ($c->connect_error) {
        $log[] = ['err', 'MySQL connection failed: ' . $c->connect_error . ' (is MySQL running? check config/db.php)'];
    } else {
        $log[] = ['ok', 'Connected to MySQL.'];
        $exists = $c->query("SHOW DATABASES LIKE '" . $c->real_escape_string($name) . "'")->num_rows > 0;
        $has_data = false;
        if ($exists) {
            $c->select_db($name);
            $has_data = $c->query("SHOW TABLES LIKE 'users'")->num_rows > 0;
        }
        if ($has_data && empty($_POST['overwrite'])) {
            $log[] = ['err', "Database '$name' already has MediCore tables. Tick the overwrite box to reinstall (this erases all data)."];
        } else {
            if ($has_data) {
                $c->query('SET FOREIGN_KEY_CHECKS=0');
                $t = $c->query('SHOW TABLES');
                while ($r = $t->fetch_row()) $c->query("DROP TABLE IF EXISTS `{$r[0]}`");
                $c->query('SET FOREIGN_KEY_CHECKS=1');
            }
            $sql = file_get_contents(__DIR__ . '/sql/medicore.sql');
            if ($c->multi_query($sql)) {
                do { if ($r = $c->store_result()) $r->free(); } while ($c->more_results() && $c->next_result());
            }
            if ($c->errno) {
                $log[] = ['err', 'Import failed: ' . $c->error];
            } else {
                $ok = true;
                $log[] = ['ok', "Database '$name' created and imported."];
                $log[] = ['ok', 'Login: admin@medicore.com / password'];
            }
        }
    }
    foreach (['backups', 'uploads/lab_reports'] as $d) {
        if (!is_dir(__DIR__ . "/$d")) @mkdir(__DIR__ . "/$d", 0755, true);
        $log[] = is_writable(__DIR__ . "/$d") ? ['ok', "Folder $d is writable."] : ['err', "Folder $d is NOT writable - fix permissions."];
    }
}
?><!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>MediCore HMS Installer</title>
<style>
body{font-family:Segoe UI,Arial,sans-serif;background:#f0f4f8;margin:0;display:flex;justify-content:center;padding:40px 16px}
.box{background:#fff;max-width:520px;width:100%;border-radius:12px;padding:28px;box-shadow:0 4px 20px rgba(0,0,0,.08)}
h2{margin:0 0 4px;color:#1a6fc4}p{color:#667}code{background:#eef3f9;padding:1px 6px;border-radius:4px}
button,a.btn{background:#1a6fc4;color:#fff;border:0;border-radius:8px;padding:10px 18px;font-size:15px;cursor:pointer;text-decoration:none;display:inline-block}
.ok{color:#1e8449}.err{color:#c0392b}li{margin:6px 0}label{display:block;margin:14px 0;font-size:14px}
</style></head><body><div class="box">
<h2>MediCore HMS Installer</h2>
<p>Will import <code>sql/medicore.sql</code> into <code><?= htmlspecialchars($name) ?></code> on <code><?= htmlspecialchars($host) ?></code> as <code><?= htmlspecialchars($user) ?></code>.</p>
<?php if ($log): ?><ul><?php foreach ($log as $l): ?><li class="<?= $l[0] ?>"><?= $l[0]==='ok'?'✔':'✘' ?> <?= htmlspecialchars($l[1]) ?></li><?php endforeach; ?></ul><?php endif; ?>
<?php if ($ok): ?>
  <p><strong>Done.</strong> For security, delete <code>install.php</code> now.</p>
  <a class="btn" href="index.php">Open MediCore</a>
<?php else: ?>
  <form method="POST">
    <label><input type="checkbox" name="overwrite" value="1"> Overwrite existing data if the database already exists</label>
    <button type="submit">Install Database</button>
  </form>
<?php endif; ?>
</div></body></html>

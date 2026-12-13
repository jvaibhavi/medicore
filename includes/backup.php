<?php
/**
 * MediCore HMS - Pure-PHP database backup helper (mysqli only, no mysqldump needed).
 */
define('BACKUP_DIR', __DIR__ . '/../backups');
define('BACKUP_KEEP', 5);

function backup_list()
{
    if (!is_dir(BACKUP_DIR)) return [];
    $files = [];
    foreach (glob(BACKUP_DIR . '/*.sql') as $f) {
        $files[] = ['name' => basename($f), 'size' => filesize($f), 'time' => filemtime($f)];
    }
    usort($files, fn($a, $b) => $b['time'] <=> $a['time']);
    return $files;
}

function backup_valid_name($name)
{
    return (bool)preg_match('/^[A-Za-z0-9_\-]+\.sql$/', $name) && is_file(BACKUP_DIR . '/' . $name);
}

function backup_create(mysqli $conn)
{
    if (!is_dir(BACKUP_DIR) && !mkdir(BACKUP_DIR, 0755, true)) {
        return [false, 'Cannot create backups folder.'];
    }
    $file = BACKUP_DIR . '/' . DB_NAME . '_' . date('Ymd_His') . '.sql';
    $fh = @fopen($file, 'w');
    if (!$fh) return [false, 'Cannot write backup file. Check folder permissions.'];

    fwrite($fh, "-- MediCore HMS backup\n-- Generated: " . date('Y-m-d H:i:s') . "\n\n");
    fwrite($fh, "SET FOREIGN_KEY_CHECKS=0;\nSET NAMES utf8mb4;\n\n");

    $tables = [];
    $res = $conn->query('SHOW TABLES');
    while ($r = $res->fetch_row()) $tables[] = $r[0];

    foreach ($tables as $t) {
        $create = $conn->query("SHOW CREATE TABLE `$t`")->fetch_row();
        fwrite($fh, "DROP TABLE IF EXISTS `$t`;\n" . $create[1] . ";\n\n");

        $rows = $conn->query("SELECT * FROM `$t`", MYSQLI_USE_RESULT);
        $batch = [];
        while ($row = $rows->fetch_row()) {
            $vals = array_map(fn($v) => $v === null ? 'NULL' : "'" . $conn->real_escape_string($v) . "'", $row);
            $batch[] = '(' . implode(',', $vals) . ')';
            if (count($batch) >= 100) {
                fwrite($fh, "INSERT INTO `$t` VALUES " . implode(",\n", $batch) . ";\n");
                $batch = [];
            }
        }
        $rows->free();
        if ($batch) fwrite($fh, "INSERT INTO `$t` VALUES " . implode(",\n", $batch) . ";\n");
        fwrite($fh, "\n");
    }
    fwrite($fh, "SET FOREIGN_KEY_CHECKS=1;\n");
    fclose($fh);

    // Keep only the newest BACKUP_KEEP files
    foreach (array_slice(backup_list(), BACKUP_KEEP) as $old) @unlink(BACKUP_DIR . '/' . $old['name']);

    return [true, basename($file)];
}

<?php
require_once 'includes/backup.php';

$action  = $_GET['action'] ?? 'list';
$success = $error = '';

if ($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    [$ok, $msg] = backup_create($conn);
    if ($ok) $success = "Backup created: $msg (latest " . BACKUP_KEEP . " backups are kept).";
    else     $error = $msg;
}

if ($action === 'download' && isset($_GET['file'])) {
    $name = basename($_GET['file']);
    if (backup_valid_name($name)) {
        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="' . $name . '"');
        header('Content-Length: ' . filesize(BACKUP_DIR . '/' . $name));
        readfile(BACKUP_DIR . '/' . $name);
        exit;
    }
    $error = 'Backup file not found.';
}

if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['file'])) {
    $name = basename($_POST['file']);
    if (backup_valid_name($name)) { unlink(BACKUP_DIR . '/' . $name); $success = "Deleted $name."; }
    else $error = 'Backup file not found.';
}

$backups = backup_list();
require_once 'views/admin/backup.php';

<?php
$action  = $_GET['action'] ?? 'list';
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = sanitize($conn, $_POST['name']);
    $spec  = sanitize($conn, $_POST['specialization']);
    $phone = sanitize($conn, $_POST['phone']);
    $email = sanitize($conn, $_POST['email']);
    $days  = sanitize($conn, $_POST['available_days']);
    $shift = sanitize($conn, $_POST['shift']);
    if ($action === 'add') {
        $conn->query("INSERT INTO doctors (name,specialization,phone,email,available_days,shift) VALUES ('$name','$spec','$phone','$email','$days','$shift')");
        $success = "Doctor added.";
    }
    if ($action === 'edit') {
        $id = (int)$_POST['id'];
        $conn->query("UPDATE doctors SET name='$name',specialization='$spec',phone='$phone',email='$email',available_days='$days',shift='$shift' WHERE id=$id");
        $success = "Doctor updated.";
    }
}

if ($action === 'toggle' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $conn->query("UPDATE doctors SET status=IF(status='Active','Inactive','Active') WHERE id=$id");
    header("Location: index.php?page=doctors");
    exit;
}

$doctors     = $conn->query("SELECT * FROM doctors ORDER BY name");
$edit_doctor = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $edit_doctor = $conn->query("SELECT * FROM doctors WHERE id=$id")->fetch_assoc();
}

require_once 'views/admin/doctors.php';

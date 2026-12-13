<?php
$action  = $_GET['action'] ?? 'list';
$success = $error = '';

if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $pid   = (int)$_POST['patient_id'];
    $aid   = (int)$_POST['appointment_id'];
    $test  = sanitize($conn, $_POST['test_name']);
    $notes = sanitize($conn, $_POST['result_notes']);
    $file  = '';
    if (!empty($_FILES['report_file']['name'])) {
        $ext  = pathinfo($_FILES['report_file']['name'], PATHINFO_EXTENSION);
        $file = 'uploads/lab_reports/' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['report_file']['tmp_name'], $file);
    }
    $status = empty($file) ? 'Pending' : 'Ready';
    $conn->query("INSERT INTO lab_reports (patient_id,appointment_id,test_name,report_file,result_notes,status) VALUES ($pid,$aid,'$test','$file','$notes','$status')");
    $success = "Lab report added.";
}

if ($action === 'ready' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $conn->query("UPDATE lab_reports SET status='Ready' WHERE id=$id");
    header("Location: index.php?page=lab");
    exit;
}

$reports = $conn->query("
    SELECT r.*, p.name as pname, p.patient_id as pid_no
    FROM lab_reports r JOIN patients p ON r.patient_id=p.id
    ORDER BY r.created_at DESC
");
$all_patients    = $conn->query("SELECT id,name,patient_id FROM patients ORDER BY name");
$all_appointments= $conn->query("SELECT a.id,p.name,a.appointment_date FROM appointments a JOIN patients p ON a.patient_id=p.id ORDER BY a.appointment_date DESC");

require_once 'views/admin/lab.php';

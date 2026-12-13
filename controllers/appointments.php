<?php
$action  = $_GET['action'] ?? 'list';
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pid    = (int)$_POST['patient_id'];
    $did    = (int)$_POST['doctor_id'];
    $date   = sanitize($conn, $_POST['appointment_date']);
    $time   = sanitize($conn, $_POST['appointment_time']);
    $reason = sanitize($conn, $_POST['reason']);
    if ($action === 'add') {
        $conn->query("INSERT INTO appointments (patient_id,doctor_id,appointment_date,appointment_time,reason) VALUES ($pid,$did,'$date','$time','$reason')");
        $success = "Appointment booked.";
    }
    if ($action === 'edit') {
        $id     = (int)$_POST['id'];
        $status = sanitize($conn, $_POST['status']);
        $notes  = sanitize($conn, $_POST['notes']);
        $conn->query("UPDATE appointments SET patient_id=$pid,doctor_id=$did,appointment_date='$date',appointment_time='$time',reason='$reason',status='$status',notes='$notes' WHERE id=$id");
        $success = "Appointment updated.";
    }
}

if ($action === 'status' && isset($_GET['id'], $_GET['s'])) {
    $id = (int)$_GET['id'];
    $s  = sanitize($conn, $_GET['s']);
    $conn->query("UPDATE appointments SET status='$s' WHERE id=$id");
    header("Location: index.php?page=appointments");
    exit;
}

$appointments = $conn->query("
    SELECT a.*, p.name as pname, p.patient_id as pid_no, d.name as dname, d.specialization
    FROM appointments a
    JOIN patients p ON a.patient_id=p.id
    JOIN doctors  d ON a.doctor_id=d.id
    ORDER BY a.appointment_date DESC, a.appointment_time DESC
");
$all_patients = $conn->query("SELECT id,name,patient_id FROM patients ORDER BY name");
$all_doctors  = $conn->query("SELECT id,name,specialization FROM doctors WHERE status='Active' ORDER BY name");

$edit_appt = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $r  = $conn->query("SELECT * FROM appointments WHERE id=$id");
    $edit_appt = $r->fetch_assoc();
}

require_once 'views/admin/appointments.php';

<?php
$uid = $_SESSION['user_id'];
$pid = $_SESSION['patient_id'] ?? 0;

$patient = $conn->query("SELECT * FROM patients WHERE id=$pid")->fetch_assoc();

if ($page === 'my_appointments' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $did    = (int)$_POST['doctor_id'];
    $date   = sanitize($conn, $_POST['appointment_date']);
    $time   = sanitize($conn, $_POST['appointment_time']);
    $reason = sanitize($conn, $_POST['reason']);
    $conn->query("INSERT INTO appointments (patient_id,doctor_id,appointment_date,appointment_time,reason) VALUES ($pid,$did,'$date','$time','$reason')");
}

$my_appointments = $conn->query("
    SELECT a.*,d.name as dname,d.specialization FROM appointments a
    JOIN doctors d ON a.doctor_id=d.id
    WHERE a.patient_id=$pid ORDER BY a.appointment_date DESC
");
$my_reports = $conn->query("SELECT * FROM lab_reports WHERE patient_id=$pid ORDER BY created_at DESC");
$my_billing = $conn->query("SELECT * FROM billing WHERE patient_id=$pid ORDER BY created_at DESC");
$all_doctors= $conn->query("SELECT id,name,specialization,available_days,shift FROM doctors WHERE status='Active' ORDER BY name");

$stats = [
    'appointments' => $conn->query("SELECT COUNT(*) c FROM appointments WHERE patient_id=$pid")->fetch_assoc()['c'],
    'pending'      => $conn->query("SELECT COUNT(*) c FROM appointments WHERE patient_id=$pid AND status='Pending'")->fetch_assoc()['c'],
    'reports'      => $conn->query("SELECT COUNT(*) c FROM lab_reports WHERE patient_id=$pid AND status='Ready'")->fetch_assoc()['c'],
    'unpaid'       => $conn->query("SELECT COUNT(*) c FROM billing WHERE patient_id=$pid AND status='Unpaid'")->fetch_assoc()['c'],
];

require_once 'views/patient/portal.php';

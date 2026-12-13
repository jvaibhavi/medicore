<?php
$stats = [];
$stats['patients']     = $conn->query("SELECT COUNT(*) c FROM patients")->fetch_assoc()['c'];
$stats['doctors']      = $conn->query("SELECT COUNT(*) c FROM doctors WHERE status='Active'")->fetch_assoc()['c'];
$stats['appointments'] = $conn->query("SELECT COUNT(*) c FROM appointments WHERE appointment_date=CURDATE()")->fetch_assoc()['c'];
$stats['pending']      = $conn->query("SELECT COUNT(*) c FROM appointments WHERE status='Pending'")->fetch_assoc()['c'];
$stats['unpaid']       = $conn->query("SELECT COUNT(*) c FROM billing WHERE status='Unpaid'")->fetch_assoc()['c'];
$stats['low_stock']    = $conn->query("SELECT COUNT(*) c FROM medicines WHERE stock_qty <= min_stock")->fetch_assoc()['c'];

$recent_appointments = $conn->query("
    SELECT a.*, p.name as patient_name, d.name as doctor_name, d.specialization
    FROM appointments a
    JOIN patients p ON a.patient_id=p.id
    JOIN doctors d ON a.doctor_id=d.id
    ORDER BY a.created_at DESC LIMIT 8
");

require_once 'views/admin/dashboard.php';

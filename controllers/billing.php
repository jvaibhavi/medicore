<?php
$action  = $_GET['action'] ?? 'list';
$success = $error = '';

if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $pid    = (int)$_POST['patient_id'];
    $aid    = (int)$_POST['appointment_id'] ?: 'NULL';  // optional appointment -> NULL (FK safe)
    $cfee   = (float)$_POST['consultation_fee'];
    $lfee   = (float)$_POST['lab_fee'];
    $mfee   = (float)$_POST['medicine_fee'];
    $total  = $cfee + $lfee + $mfee;
    $inv    = 'INV' . date('Ymd') . rand(100,999);
    $conn->query("INSERT INTO billing (invoice_no,patient_id,appointment_id,consultation_fee,lab_fee,medicine_fee,total) VALUES ('$inv',$pid,$aid,$cfee,$lfee,$mfee,$total)");
    $success = "Invoice $inv created.";
}

if ($action === 'pay' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $conn->query("UPDATE billing SET status='Paid' WHERE id=$id");
    header("Location: index.php?page=billing");
    exit;
}

if ($action === 'pdf' && isset($_GET['id'])) {
    require_once 'includes/pdf.php';
    $id  = (int)$_GET['id'];
    $row = $conn->query("SELECT b.*,p.name as pname,p.patient_id as pid_no,p.phone,p.address FROM billing b JOIN patients p ON b.patient_id=p.id WHERE b.id=$id")->fetch_assoc();
    if ($row) {
        $pdf = generate_invoice_pdf($row);
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $row['invoice_no'] . '.pdf"');
        header('Content-Length: ' . strlen($pdf));
        echo $pdf;
        exit;
    }
    $error = "Invoice not found.";
}

$bills = $conn->query("
    SELECT b.*,p.name as pname,p.patient_id as pid_no
    FROM billing b JOIN patients p ON b.patient_id=p.id
    ORDER BY b.created_at DESC
");
$all_patients    = $conn->query("SELECT id,name,patient_id FROM patients ORDER BY name");
$all_appointments= $conn->query("SELECT a.id,p.name,a.appointment_date FROM appointments a JOIN patients p ON a.patient_id=p.id ORDER BY a.appointment_date DESC");

require_once 'views/admin/billing.php';

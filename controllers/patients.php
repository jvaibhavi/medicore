<?php
$action = $_GET['action'] ?? 'list';
$success = $error = '';

if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = sanitize($conn, $_POST['name']);
    $dob   = sanitize($conn, $_POST['dob']);
    $gen   = sanitize($conn, $_POST['gender']);
    $bg    = sanitize($conn, $_POST['blood_group']);
    $phone = sanitize($conn, $_POST['phone']);
    $addr  = sanitize($conn, $_POST['address']);
    $hist  = sanitize($conn, $_POST['medical_history']);
    $pid   = 'PAT' . strtoupper(substr(md5(time()),0,6));
    $email = sanitize($conn, $_POST['email']);
    $pass  = password_hash('patient123', PASSWORD_DEFAULT);
    $conn->query("INSERT INTO users (name,email,password,role) VALUES ('$name','$email','$pass','patient')");
    $uid = $conn->insert_id;
    $conn->query("INSERT INTO patients (user_id,patient_id,name,dob,gender,blood_group,phone,address,medical_history) VALUES ($uid,'$pid','$name','$dob','$gen','$bg','$phone','$addr','$hist')");
    $success = "Patient added successfully. Default password: patient123";
}

if ($action === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $conn->query("DELETE FROM patients WHERE id=$id");
    header("Location: index.php?page=patients");
    exit;
}

$search = sanitize($conn, $_GET['search'] ?? '');
$where  = $search ? "WHERE name LIKE '%$search%' OR patient_id LIKE '%$search%' OR phone LIKE '%$search%'" : '';
$patients = $conn->query("SELECT * FROM patients $where ORDER BY created_at DESC");

$edit_patient = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $r  = $conn->query("SELECT * FROM patients WHERE id=$id");
    $edit_patient = $r->fetch_assoc();
}
if ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id   = (int)$_POST['id'];
    $name = sanitize($conn, $_POST['name']);
    $dob  = sanitize($conn, $_POST['dob']);
    $gen  = sanitize($conn, $_POST['gender']);
    $bg   = sanitize($conn, $_POST['blood_group']);
    $phone= sanitize($conn, $_POST['phone']);
    $addr = sanitize($conn, $_POST['address']);
    $hist = sanitize($conn, $_POST['medical_history']);
    $conn->query("UPDATE patients SET name='$name',dob='$dob',gender='$gen',blood_group='$bg',phone='$phone',address='$addr',medical_history='$hist' WHERE id=$id");
    $success = "Patient updated.";
    $patients = $conn->query("SELECT * FROM patients ORDER BY created_at DESC");
}

require_once 'views/admin/patients.php';

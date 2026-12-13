<?php
$action = $page;
$error = '';

if ($action === 'logout') {
    session_destroy();
    header("Location: index.php?page=login");
    exit;
}

if ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($conn, $_POST['email']);
    $password = $_POST['password'];
    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['role']    = $user['role'];
            if ($user['role'] === 'admin') {
                header("Location: index.php?page=dashboard");
            } else {
                // link patient record
                $uid = $user['id'];
                $pr = $conn->query("SELECT id FROM patients WHERE user_id=$uid");
                if ($pr->num_rows) {
                    $p = $pr->fetch_assoc();
                    $_SESSION['patient_id'] = $p['id'];
                }
                header("Location: index.php?page=patient_dashboard");
            }
            exit;
        }
    }
    $error = "Invalid email or password.";
}

if ($action === 'register' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = sanitize($conn, $_POST['name']);
    $email  = sanitize($conn, $_POST['email']);
    $phone  = sanitize($conn, $_POST['phone']);
    $dob    = sanitize($conn, $_POST['dob']);
    $gender = sanitize($conn, $_POST['gender']);
    $bg     = sanitize($conn, $_POST['blood_group']);
    $pass   = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $pid    = 'PAT' . strtoupper(substr(md5(time()),0,6));

    $check = $conn->query("SELECT id FROM users WHERE email='$email'");
    if ($check->num_rows > 0) {
        $error = "Email already registered.";
    } else {
        $conn->query("INSERT INTO users (name,email,password,role) VALUES ('$name','$email','$pass','patient')");
        $uid = $conn->insert_id;
        $conn->query("INSERT INTO patients (user_id,patient_id,name,dob,gender,blood_group,phone) VALUES ($uid,'$pid','$name','$dob','$gender','$bg','$phone')");
        $_SESSION['user_id']    = $uid;
        $_SESSION['name']       = $name;
        $_SESSION['role']       = 'patient';
        $pr = $conn->query("SELECT id FROM patients WHERE user_id=$uid");
        $p  = $pr->fetch_assoc();
        $_SESSION['patient_id'] = $p['id'];
        header("Location: index.php?page=patient_dashboard");
        exit;
    }
}

require_once 'views/shared/auth.php';

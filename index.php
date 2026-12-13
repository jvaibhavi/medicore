<?php
session_start();
require_once 'config/db.php';

$page = $_GET['page'] ?? 'login';

// Auth guard
$protected_admin = ['dashboard','patients','doctors','appointments','billing','lab','pharmacy','backup'];
$protected_patient = ['patient_dashboard','my_appointments','my_reports','my_billing'];

if (in_array($page, $protected_admin)) {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        header("Location: index.php?page=login");
        exit;
    }
}
if (in_array($page, $protected_patient)) {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient') {
        header("Location: index.php?page=login");
        exit;
    }
}

// Route to controller
$controllers = [
    'login'             => 'controllers/auth.php',
    'logout'            => 'controllers/auth.php',
    'register'          => 'controllers/auth.php',
    'dashboard'         => 'controllers/dashboard.php',
    'patients'          => 'controllers/patients.php',
    'doctors'           => 'controllers/doctors.php',
    'appointments'      => 'controllers/appointments.php',
    'billing'           => 'controllers/billing.php',
    'lab'               => 'controllers/lab.php',
    'pharmacy'          => 'controllers/pharmacy.php',
    'backup'            => 'controllers/backup.php',
    'patient_dashboard' => 'controllers/patient_portal.php',
    'my_appointments'   => 'controllers/patient_portal.php',
    'my_reports'        => 'controllers/patient_portal.php',
    'my_billing'        => 'controllers/patient_portal.php',
];

if (isset($controllers[$page])) {
    require_once $controllers[$page];
} else {
    require_once 'views/shared/404.php';
}

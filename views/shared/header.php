<?php
$current_page = $_GET['page'] ?? 'dashboard';
$is_admin = ($_SESSION['role'] ?? '') === 'admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>MediCore HMS</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="sidebar">
  <div class="sidebar-brand">
    <i class="fa fa-hospital-alt" style="color:var(--primary);font-size:22px"></i>
    <div>Medi<span>Core</span><small>Hospital Management</small></div>
  </div>
  <nav class="sidebar-nav">
  <?php if ($is_admin): ?>
    <div class="sidebar-section">Main</div>
    <a href="index.php?page=dashboard" class="<?= $current_page=='dashboard'?'active':'' ?>"><i class="fa fa-th-large"></i><span>Dashboard</span></a>
    <div class="sidebar-section">Management</div>
    <a href="index.php?page=patients" class="<?= $current_page=='patients'?'active':'' ?>"><i class="fa fa-users"></i><span>Patients</span></a>
    <a href="index.php?page=doctors"  class="<?= $current_page=='doctors'?'active':'' ?>"><i class="fa fa-user-md"></i><span>Doctors</span></a>
    <a href="index.php?page=appointments" class="<?= $current_page=='appointments'?'active':'' ?>"><i class="fa fa-calendar-check"></i><span>Appointments</span></a>
    <div class="sidebar-section">Clinical</div>
    <a href="index.php?page=billing"  class="<?= $current_page=='billing'?'active':'' ?>"><i class="fa fa-file-invoice-dollar"></i><span>Billing</span></a>
    <a href="index.php?page=lab"      class="<?= $current_page=='lab'?'active':'' ?>"><i class="fa fa-flask"></i><span>Lab Reports</span></a>
    <a href="index.php?page=pharmacy" class="<?= $current_page=='pharmacy'?'active':'' ?>"><i class="fa fa-pills"></i><span>Pharmacy</span></a>
    <div class="sidebar-section">System</div>
    <a href="index.php?page=backup"   class="<?= $current_page=='backup'?'active':'' ?>"><i class="fa fa-database"></i><span>Backup</span></a>
  <?php else: ?>
    <div class="sidebar-section">My Portal</div>
    <a href="index.php?page=patient_dashboard" class="<?= $current_page=='patient_dashboard'?'active':'' ?>"><i class="fa fa-home"></i><span>Dashboard</span></a>
    <a href="index.php?page=my_appointments"   class="<?= $current_page=='my_appointments'?'active':'' ?>"><i class="fa fa-calendar"></i><span>Appointments</span></a>
    <a href="index.php?page=my_reports"        class="<?= $current_page=='my_reports'?'active':'' ?>"><i class="fa fa-file-medical"></i><span>Lab Reports</span></a>
    <a href="index.php?page=my_billing"        class="<?= $current_page=='my_billing'?'active':'' ?>"><i class="fa fa-receipt"></i><span>My Bills</span></a>
  <?php endif; ?>
  </nav>
  <div class="sidebar-footer">
    <a href="index.php?page=logout" style="color:#8a9bb0;text-decoration:none;font-size:12px"><i class="fa fa-sign-out-alt"></i> Logout</a>
  </div>
</div>
<div class="main">
  <div class="topbar">
    <h4><?= ucwords(str_replace('_',' ',$current_page)) ?></h4>
    <div class="topbar-right">
      <span class="topbar-user"><i class="fa fa-user-circle"></i> <?= htmlspecialchars($_SESSION['name'] ?? '') ?></span>
      <span class="badge badge-<?= $is_admin?'confirmed':'pending' ?>"><?= $is_admin?'Admin':'Patient' ?></span>
    </div>
  </div>
  <div class="content">

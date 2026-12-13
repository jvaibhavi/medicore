<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>MediCore HMS - Login</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="auth-page">
<div class="auth-card">
  <div class="auth-logo">
    <h2><i class="fa fa-hospital-alt"></i> MediCore</h2>
    <p>Hospital Management System</p>
  </div>

  <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

  <div class="auth-tabs">
    <button class="<?= $page=='login'?'active':'' ?>" onclick="showTab('login')">Login</button>
    <button class="<?= $page=='register'?'active':'' ?>" onclick="showTab('register')">Register</button>
  </div>

  <!-- Login Form -->
  <div id="tab-login" style="display:<?= $page=='register'?'none':'block' ?>">
    <form method="POST" action="index.php?page=login">
      <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" class="form-control" placeholder="Enter email" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" class="form-control" placeholder="Enter password" required>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:6px">
        <i class="fa fa-sign-in-alt"></i> Login
      </button>
    </form>
    <p style="text-align:center;margin-top:16px;font-size:12px;color:#888">
      Admin: admin@medicore.com / password
    </p>
  </div>

  <!-- Register Form -->
  <div id="tab-register" style="display:<?= $page=='register'?'block':'none' ?>">
    <form method="POST" action="index.php?page=register">
      <div class="row">
        <div class="col">
          <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" class="form-control" required>
          </div>
        </div>
        <div class="col">
          <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" required>
          </div>
        </div>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="row">
        <div class="col">
          <div class="form-group">
            <label>Date of Birth</label>
            <input type="date" name="dob" class="form-control" required>
          </div>
        </div>
        <div class="col">
          <div class="form-group">
            <label>Gender</label>
            <select name="gender" class="form-control">
              <option>Male</option><option>Female</option><option>Other</option>
            </select>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col">
          <div class="form-group">
            <label>Blood Group</label>
            <select name="blood_group" class="form-control">
              <option>A+</option><option>A-</option><option>B+</option><option>B-</option>
              <option>O+</option><option>O-</option><option>AB+</option><option>AB-</option>
            </select>
          </div>
        </div>
        <div class="col">
          <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required minlength="6">
          </div>
        </div>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">
        <i class="fa fa-user-plus"></i> Create Account
      </button>
    </form>
  </div>
</div>
</div>
<script>
function showTab(t) {
  document.getElementById('tab-login').style.display    = t==='login'    ? 'block':'none';
  document.getElementById('tab-register').style.display = t==='register' ? 'block':'none';
}
</script>
</body>
</html>

<?php require_once 'views/shared/header.php'; ?>

<div class="stat-grid">
  <div class="stat-card">
    <div class="stat-icon" style="background:#e8f1fb"><i class="fa fa-users" style="color:#1a6fc4"></i></div>
    <div class="stat-info"><label>Total Patients</label><span><?= $stats['patients'] ?></span></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:#e8f9f0"><i class="fa fa-user-md" style="color:#2ecc71"></i></div>
    <div class="stat-info"><label>Active Doctors</label><span><?= $stats['doctors'] ?></span></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:#fff8e8"><i class="fa fa-calendar-check" style="color:#f39c12"></i></div>
    <div class="stat-info"><label>Today's Appts</label><span><?= $stats['appointments'] ?></span></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:#fdecea"><i class="fa fa-clock" style="color:#e74c3c"></i></div>
    <div class="stat-info"><label>Pending Appts</label><span><?= $stats['pending'] ?></span></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:#fdecea"><i class="fa fa-file-invoice-dollar" style="color:#e74c3c"></i></div>
    <div class="stat-info"><label>Unpaid Bills</label><span><?= $stats['unpaid'] ?></span></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:#fdecea"><i class="fa fa-pills" style="color:#e74c3c"></i></div>
    <div class="stat-info"><label>Low Stock Items</label><span><?= $stats['low_stock'] ?></span></div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <span><i class="fa fa-list"></i> Recent Appointments</span>
    <a href="index.php?page=appointments" class="btn btn-outline btn-sm">View All</a>
  </div>
  <div class="table-responsive">
    <table>
      <thead>
        <tr><th>Patient</th><th>Doctor</th><th>Date</th><th>Time</th><th>Reason</th><th>Status</th><th>Actions</th></tr>
      </thead>
      <tbody>
      <?php while($a = $recent_appointments->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($a['patient_name']) ?></td>
          <td><?= htmlspecialchars($a['doctor_name']) ?><br><small style="color:#888"><?= $a['specialization'] ?></small></td>
          <td><?= date('d M Y', strtotime($a['appointment_date'])) ?></td>
          <td><?= date('h:i A', strtotime($a['appointment_time'])) ?></td>
          <td><?= htmlspecialchars(substr($a['reason'],0,30)) ?>...</td>
          <td><span class="badge badge-<?= strtolower($a['status']) ?>"><?= $a['status'] ?></span></td>
          <td>
            <?php if($a['status']==='Pending'): ?>
              <a href="index.php?page=appointments&action=status&id=<?= $a['id'] ?>&s=Confirmed" class="btn btn-success btn-sm">Confirm</a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once 'views/shared/footer.php'; ?>

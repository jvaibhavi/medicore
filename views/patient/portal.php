<?php require_once 'views/shared/header.php'; ?>

<!-- Patient info bar -->
<div style="background:#fff;border-radius:10px;padding:14px 18px;margin-bottom:20px;border:1px solid #e9ecef;display:flex;align-items:center;gap:16px">
  <div style="width:48px;height:48px;background:#e8f1fb;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:20px;color:var(--primary)"><i class="fa fa-user-circle"></i></div>
  <div>
    <div style="font-weight:600;font-size:15px"><?= htmlspecialchars($patient['name'] ?? '') ?></div>
    <div style="font-size:12px;color:#888"><?= $patient['patient_id'] ?? '' ?> &bull; <?= $patient['blood_group'] ?? '' ?> &bull; <?= $patient['gender'] ?? '' ?></div>
  </div>
</div>

<?php if($page === 'patient_dashboard'): ?>
<!-- Dashboard -->
<div class="stat-grid">
  <div class="stat-card">
    <div class="stat-icon" style="background:#e8f1fb"><i class="fa fa-calendar" style="color:#1a6fc4"></i></div>
    <div class="stat-info"><label>My Appointments</label><span><?= $stats['appointments'] ?></span></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:#fff8e8"><i class="fa fa-clock" style="color:#f39c12"></i></div>
    <div class="stat-info"><label>Pending</label><span><?= $stats['pending'] ?></span></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:#e8f9f0"><i class="fa fa-flask" style="color:#2ecc71"></i></div>
    <div class="stat-info"><label>Reports Ready</label><span><?= $stats['reports'] ?></span></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:#fdecea"><i class="fa fa-receipt" style="color:#e74c3c"></i></div>
    <div class="stat-info"><label>Unpaid Bills</label><span><?= $stats['unpaid'] ?></span></div>
  </div>
</div>

<div class="card">
  <div class="card-header"><span>My Recent Appointments</span><a href="index.php?page=my_appointments" class="btn btn-outline btn-sm">View All</a></div>
  <div class="table-responsive">
    <table>
      <thead><tr><th>Doctor</th><th>Specialization</th><th>Date</th><th>Time</th><th>Status</th></tr></thead>
      <tbody>
      <?php $my_appointments->data_seek(0); $c=0; while($a=$my_appointments->fetch_assoc() and $c<5): $c++; ?>
        <tr>
          <td><?= htmlspecialchars($a['dname']) ?></td>
          <td><?= $a['specialization'] ?></td>
          <td><?= date('d M Y',strtotime($a['appointment_date'])) ?></td>
          <td><?= date('h:i A',strtotime($a['appointment_time'])) ?></td>
          <td><span class="badge badge-<?= strtolower($a['status']) ?>"><?= $a['status'] ?></span></td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<?php elseif($page === 'my_appointments'): ?>
<!-- Appointments Page -->
<div class="page-header">
  <h5><i class="fa fa-calendar"></i> My Appointments</h5>
  <button class="btn btn-primary" onclick="openModal('modal-book')"><i class="fa fa-plus"></i> Book Appointment</button>
</div>

<div class="card">
  <div class="table-responsive">
    <table>
      <thead><tr><th>Doctor</th><th>Specialization</th><th>Date</th><th>Time</th><th>Reason</th><th>Notes</th><th>Status</th></tr></thead>
      <tbody>
      <?php $my_appointments->data_seek(0); while($a=$my_appointments->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($a['dname']) ?></td>
          <td><?= $a['specialization'] ?></td>
          <td><?= date('d M Y',strtotime($a['appointment_date'])) ?></td>
          <td><?= date('h:i A',strtotime($a['appointment_time'])) ?></td>
          <td><?= htmlspecialchars(substr($a['reason'],0,30)) ?>...</td>
          <td><?= $a['notes'] ? htmlspecialchars(substr($a['notes'],0,30)).'...' : '<span style="color:#ccc">—</span>' ?></td>
          <td><span class="badge badge-<?= strtolower($a['status']) ?>"><?= $a['status'] ?></span></td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Book Appointment Modal -->
<div class="modal-overlay" id="modal-book">
  <div class="modal">
    <div class="modal-header">Book Appointment <button class="close-btn" onclick="closeModal('modal-book')">&times;</button></div>
    <form method="POST" action="index.php?page=my_appointments">
    <div class="modal-body">
      <div class="form-group"><label>Select Doctor</label>
        <select name="doctor_id" class="form-control" required>
          <option value="">-- Choose Doctor --</option>
          <?php while($d=$all_doctors->fetch_assoc()): ?>
            <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['name']) ?> - <?= $d['specialization'] ?> (<?= $d['available_days'] ?>, <?= $d['shift'] ?>)</option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="row">
        <div class="col"><div class="form-group"><label>Date</label><input type="date" name="appointment_date" class="form-control" required min="<?= date('Y-m-d') ?>"></div></div>
        <div class="col"><div class="form-group"><label>Time</label><input type="time" name="appointment_time" class="form-control" required></div></div>
      </div>
      <div class="form-group"><label>Reason / Symptoms</label><textarea name="reason" class="form-control" rows="3" required placeholder="Describe your symptoms or reason for visit..."></textarea></div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-outline" onclick="closeModal('modal-book')">Cancel</button>
      <button type="submit" class="btn btn-primary"><i class="fa fa-calendar-plus"></i> Book</button>
    </div>
    </form>
  </div>
</div>

<?php elseif($page === 'my_reports'): ?>
<!-- Lab Reports Page -->
<div class="page-header"><h5><i class="fa fa-flask"></i> My Lab Reports</h5></div>
<div class="card">
  <div class="table-responsive">
    <table>
      <thead><tr><th>Test Name</th><th>Result Notes</th><th>Status</th><th>Date</th><th>File</th></tr></thead>
      <tbody>
      <?php $my_reports->data_seek(0); while($r=$my_reports->fetch_assoc()): ?>
        <tr>
          <td><strong><?= htmlspecialchars($r['test_name']) ?></strong></td>
          <td><?= htmlspecialchars($r['result_notes'] ?: '—') ?></td>
          <td><span class="badge badge-<?= strtolower($r['status']) ?>"><?= $r['status'] ?></span></td>
          <td><?= date('d M Y',strtotime($r['created_at'])) ?></td>
          <td><?= $r['report_file'] ? '<a href="'.$r['report_file'].'" target="_blank" class="btn btn-outline btn-sm"><i class="fa fa-download"></i> Download</a>' : '—' ?></td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<?php elseif($page === 'my_billing'): ?>
<!-- Billing Page -->
<div class="page-header"><h5><i class="fa fa-receipt"></i> My Bills</h5></div>
<div class="card">
  <div class="table-responsive">
    <table>
      <thead><tr><th>Invoice No</th><th>Consult</th><th>Lab</th><th>Medicine</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
      <tbody>
      <?php $my_billing->data_seek(0); while($b=$my_billing->fetch_assoc()): ?>
        <tr>
          <td><strong><?= $b['invoice_no'] ?></strong></td>
          <td>₹<?= number_format($b['consultation_fee'],2) ?></td>
          <td>₹<?= number_format($b['lab_fee'],2) ?></td>
          <td>₹<?= number_format($b['medicine_fee'],2) ?></td>
          <td><strong>₹<?= number_format($b['total'],2) ?></strong></td>
          <td><span class="badge badge-<?= strtolower($b['status']) ?>"><?= $b['status'] ?></span></td>
          <td><?= date('d M Y',strtotime($b['created_at'])) ?></td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<?php require_once 'views/shared/footer.php'; ?>

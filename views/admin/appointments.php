<?php require_once 'views/shared/header.php'; ?>

<?php if($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

<div class="page-header">
  <h5><i class="fa fa-calendar-check"></i> Appointments</h5>
  <button class="btn btn-primary" onclick="openModal('modal-add')"><i class="fa fa-plus"></i> Book Appointment</button>
</div>

<div class="card">
  <div class="card-header"><span>All Appointments</span></div>
  <div class="table-responsive">
    <table>
      <thead><tr><th>Patient</th><th>Doctor</th><th>Date</th><th>Time</th><th>Reason</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
      <?php while($a = $appointments->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($a['pname']) ?><br><small style="color:#888"><?= $a['pid_no'] ?></small></td>
          <td><?= htmlspecialchars($a['dname']) ?><br><small style="color:#888"><?= $a['specialization'] ?></small></td>
          <td><?= date('d M Y', strtotime($a['appointment_date'])) ?></td>
          <td><?= date('h:i A', strtotime($a['appointment_time'])) ?></td>
          <td><?= htmlspecialchars(substr($a['reason'],0,28)) ?>...</td>
          <td><span class="badge badge-<?= strtolower($a['status']) ?>"><?= $a['status'] ?></span></td>
          <td style="display:flex;gap:4px;flex-wrap:wrap">
            <?php if($a['status']==='Pending'): ?>
              <a href="index.php?page=appointments&action=status&id=<?= $a['id'] ?>&s=Confirmed" class="btn btn-success btn-sm">Confirm</a>
            <?php endif; ?>
            <?php if($a['status']==='Confirmed'): ?>
              <a href="index.php?page=appointments&action=status&id=<?= $a['id'] ?>&s=Completed" class="btn btn-outline btn-sm">Complete</a>
            <?php endif; ?>
            <a href="index.php?page=appointments&action=edit&id=<?= $a['id'] ?>" class="btn btn-outline btn-sm"><i class="fa fa-edit"></i></a>
            <a href="index.php?page=appointments&action=status&id=<?= $a['id'] ?>&s=Cancelled" class="btn btn-danger btn-sm" onclick="return confirm('Cancel this appointment?')"><i class="fa fa-times"></i></a>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Add Modal -->
<div class="modal-overlay" id="modal-add">
  <div class="modal">
    <div class="modal-header">Book Appointment <button class="close-btn" onclick="closeModal('modal-add')">&times;</button></div>
    <form method="POST" action="index.php?page=appointments&action=add">
    <div class="modal-body">
      <div class="form-group"><label>Patient</label>
        <select name="patient_id" class="form-control" required>
          <option value="">-- Select Patient --</option>
          <?php while($p=$all_patients->fetch_assoc()): ?>
            <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?> (<?= $p['patient_id'] ?>)</option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="form-group"><label>Doctor</label>
        <select name="doctor_id" class="form-control" required>
          <option value="">-- Select Doctor --</option>
          <?php while($d=$all_doctors->fetch_assoc()): ?>
            <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['name']) ?> - <?= $d['specialization'] ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="row">
        <div class="col"><div class="form-group"><label>Date</label><input type="date" name="appointment_date" class="form-control" required min="<?= date('Y-m-d') ?>"></div></div>
        <div class="col"><div class="form-group"><label>Time</label><input type="time" name="appointment_time" class="form-control" required></div></div>
      </div>
      <div class="form-group"><label>Reason / Symptoms</label><textarea name="reason" class="form-control" rows="3" required></textarea></div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-outline" onclick="closeModal('modal-add')">Cancel</button>
      <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Book</button>
    </div>
    </form>
  </div>
</div>

<?php if($edit_appt): ?>
<div class="modal-overlay open" id="modal-edit">
  <div class="modal">
    <div class="modal-header">Edit Appointment <button class="close-btn" onclick="location.href='index.php?page=appointments'">&times;</button></div>
    <form method="POST" action="index.php?page=appointments&action=edit">
    <input type="hidden" name="id" value="<?= $edit_appt['id'] ?>">
    <div class="modal-body">
      <div class="form-group"><label>Patient</label>
        <select name="patient_id" class="form-control">
          <?php $all_patients->data_seek(0); while($p=$all_patients->fetch_assoc()): ?>
            <option value="<?= $p['id'] ?>" <?= $edit_appt['patient_id']==$p['id']?'selected':'' ?>><?= htmlspecialchars($p['name']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="form-group"><label>Doctor</label>
        <select name="doctor_id" class="form-control">
          <?php $all_doctors->data_seek(0); while($d=$all_doctors->fetch_assoc()): ?>
            <option value="<?= $d['id'] ?>" <?= $edit_appt['doctor_id']==$d['id']?'selected':'' ?>><?= htmlspecialchars($d['name']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="row">
        <div class="col"><div class="form-group"><label>Date</label><input type="date" name="appointment_date" class="form-control" value="<?= $edit_appt['appointment_date'] ?>"></div></div>
        <div class="col"><div class="form-group"><label>Time</label><input type="time" name="appointment_time" class="form-control" value="<?= $edit_appt['appointment_time'] ?>"></div></div>
      </div>
      <div class="form-group"><label>Status</label>
        <select name="status" class="form-control">
          <?php foreach(['Pending','Confirmed','Completed','Cancelled'] as $s): ?>
            <option <?= $edit_appt['status']===$s?'selected':'' ?>><?= $s ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Reason</label><textarea name="reason" class="form-control" rows="2"><?= htmlspecialchars($edit_appt['reason']) ?></textarea></div>
      <div class="form-group"><label>Doctor Notes</label><textarea name="notes" class="form-control" rows="2"><?= htmlspecialchars($edit_appt['notes']) ?></textarea></div>
    </div>
    <div class="modal-footer">
      <a href="index.php?page=appointments" class="btn btn-outline">Cancel</a>
      <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Update</button>
    </div>
    </form>
  </div>
</div>
<?php endif; ?>

<?php require_once 'views/shared/footer.php'; ?>

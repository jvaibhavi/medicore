<?php require_once 'views/shared/header.php'; ?>

<?php if($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

<div class="page-header">
  <h5><i class="fa fa-flask"></i> Lab Reports</h5>
  <button class="btn btn-primary" onclick="openModal('modal-add')"><i class="fa fa-plus"></i> Add Report</button>
</div>

<div class="card">
  <div class="card-header"><span>All Lab Reports</span></div>
  <div class="table-responsive">
    <table>
      <thead><tr><th>Patient</th><th>Test Name</th><th>Result Notes</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
      <tbody>
      <?php while($r = $reports->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($r['pname']) ?><br><small style="color:#888"><?= $r['pid_no'] ?></small></td>
          <td><strong><?= htmlspecialchars($r['test_name']) ?></strong></td>
          <td><?= htmlspecialchars(substr($r['result_notes'],0,40)) ?>...</td>
          <td><span class="badge badge-<?= strtolower($r['status']) ?>"><?= $r['status'] ?></span></td>
          <td><?= date('d M Y', strtotime($r['created_at'])) ?></td>
          <td style="display:flex;gap:4px">
            <?php if($r['status']==='Pending'): ?>
              <a href="index.php?page=lab&action=ready&id=<?= $r['id'] ?>" class="btn btn-success btn-sm">Mark Ready</a>
            <?php endif; ?>
            <?php if($r['report_file']): ?>
              <a href="<?= $r['report_file'] ?>" target="_blank" class="btn btn-outline btn-sm"><i class="fa fa-eye"></i> View</a>
            <?php endif; ?>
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
    <div class="modal-header">Add Lab Report <button class="close-btn" onclick="closeModal('modal-add')">&times;</button></div>
    <form method="POST" action="index.php?page=lab&action=add" enctype="multipart/form-data">
    <div class="modal-body">
      <div class="form-group"><label>Patient</label>
        <select name="patient_id" class="form-control" required>
          <option value="">-- Select Patient --</option>
          <?php while($p=$all_patients->fetch_assoc()): ?>
            <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?> (<?= $p['patient_id'] ?>)</option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="form-group"><label>Appointment (Optional)</label>
        <select name="appointment_id" class="form-control">
          <option value="0">-- None --</option>
          <?php while($a=$all_appointments->fetch_assoc()): ?>
            <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['name']) ?> - <?= date('d M Y',strtotime($a['appointment_date'])) ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="form-group"><label>Test Name</label><input type="text" name="test_name" class="form-control" placeholder="e.g. CBC, Blood Sugar, X-Ray" required></div>
      <div class="form-group"><label>Result Notes</label><textarea name="result_notes" class="form-control" rows="3" placeholder="Enter test results or notes..."></textarea></div>
      <div class="form-group"><label>Upload Report File (PDF/Image)</label><input type="file" name="report_file" class="form-control" accept=".pdf,.jpg,.png,.jpeg"></div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-outline" onclick="closeModal('modal-add')">Cancel</button>
      <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save Report</button>
    </div>
    </form>
  </div>
</div>

<?php require_once 'views/shared/footer.php'; ?>

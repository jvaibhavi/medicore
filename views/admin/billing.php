<?php require_once 'views/shared/header.php'; ?>

<?php if($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
<?php if($error):   ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

<div class="page-header">
  <h5><i class="fa fa-file-invoice-dollar"></i> Billing & Invoices</h5>
  <button class="btn btn-primary" onclick="openModal('modal-add')"><i class="fa fa-plus"></i> Create Invoice</button>
</div>

<div class="card">
  <div class="card-header"><span>All Invoices</span></div>
  <div class="table-responsive">
    <table>
      <thead><tr><th>Invoice No</th><th>Patient</th><th>Consult Fee</th><th>Lab Fee</th><th>Medicine Fee</th><th>Total</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
      <tbody>
      <?php while($b = $bills->fetch_assoc()): ?>
        <tr>
          <td><strong><?= $b['invoice_no'] ?></strong></td>
          <td><?= htmlspecialchars($b['pname']) ?><br><small style="color:#888"><?= $b['pid_no'] ?></small></td>
          <td>₹<?= number_format($b['consultation_fee'],2) ?></td>
          <td>₹<?= number_format($b['lab_fee'],2) ?></td>
          <td>₹<?= number_format($b['medicine_fee'],2) ?></td>
          <td><strong>₹<?= number_format($b['total'],2) ?></strong></td>
          <td><span class="badge badge-<?= strtolower($b['status']) ?>"><?= $b['status'] ?></span></td>
          <td><?= date('d M Y', strtotime($b['created_at'])) ?></td>
          <td style="display:flex;gap:4px">
            <?php if($b['status']==='Unpaid'): ?>
              <a href="index.php?page=billing&action=pay&id=<?= $b['id'] ?>" class="btn btn-success btn-sm" onclick="return confirm('Mark as paid?')"><i class="fa fa-check"></i> Paid</a>
            <?php endif; ?>
            <a href="index.php?page=billing&action=pdf&id=<?= $b['id'] ?>" class="btn btn-outline btn-sm"><i class="fa fa-download"></i> PDF</a>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Add Invoice Modal -->
<div class="modal-overlay" id="modal-add">
  <div class="modal">
    <div class="modal-header">Create Invoice <button class="close-btn" onclick="closeModal('modal-add')">&times;</button></div>
    <form method="POST" action="index.php?page=billing&action=add">
    <div class="modal-body">
      <div class="form-group"><label>Patient</label>
        <select name="patient_id" class="form-control" required>
          <option value="">-- Select Patient --</option>
          <?php while($p=$all_patients->fetch_assoc()): ?>
            <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?> (<?= $p['patient_id'] ?>)</option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="form-group"><label>Appointment</label>
        <select name="appointment_id" class="form-control">
          <option value="0">-- Select Appointment (Optional) --</option>
          <?php while($a=$all_appointments->fetch_assoc()): ?>
            <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['name']) ?> - <?= date('d M Y',strtotime($a['appointment_date'])) ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="row">
        <div class="col"><div class="form-group"><label>Consultation Fee (₹)</label><input type="number" step="0.01" name="consultation_fee" class="form-control" value="0" oninput="calcTotal()"></div></div>
        <div class="col"><div class="form-group"><label>Lab Fee (₹)</label><input type="number" step="0.01" name="lab_fee" class="form-control" value="0" oninput="calcTotal()"></div></div>
        <div class="col"><div class="form-group"><label>Medicine Fee (₹)</label><input type="number" step="0.01" name="medicine_fee" class="form-control" value="0" oninput="calcTotal()"></div></div>
      </div>
      <div style="background:#f8fafc;border-radius:8px;padding:12px;text-align:right;font-size:18px;font-weight:700;color:var(--primary)">
        Total: ₹<span id="total-display">0.00</span>
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-outline" onclick="closeModal('modal-add')">Cancel</button>
      <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Create Invoice</button>
    </div>
    </form>
  </div>
</div>

<script>
function calcTotal() {
  const c = parseFloat(document.querySelector('[name=consultation_fee]').value)||0;
  const l = parseFloat(document.querySelector('[name=lab_fee]').value)||0;
  const m = parseFloat(document.querySelector('[name=medicine_fee]').value)||0;
  document.getElementById('total-display').textContent = (c+l+m).toFixed(2);
}
</script>

<?php require_once 'views/shared/footer.php'; ?>

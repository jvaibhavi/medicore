<?php require_once 'views/shared/header.php'; ?>

<?php if($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

<div class="page-header">
  <h5><i class="fa fa-user-md"></i> Doctor & Staff Management</h5>
  <button class="btn btn-primary" onclick="openModal('modal-add')"><i class="fa fa-plus"></i> Add Doctor</button>
</div>

<div class="card">
  <div class="card-header"><span>All Doctors</span></div>
  <div class="table-responsive">
    <table>
      <thead><tr><th>Name</th><th>Specialization</th><th>Phone</th><th>Email</th><th>Available Days</th><th>Shift</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
      <?php while($d = $doctors->fetch_assoc()): ?>
        <tr>
          <td><strong><?= htmlspecialchars($d['name']) ?></strong></td>
          <td><?= $d['specialization'] ?></td>
          <td><?= $d['phone'] ?></td>
          <td><?= $d['email'] ?></td>
          <td><small><?= $d['available_days'] ?></small></td>
          <td><?= $d['shift'] ?></td>
          <td><span class="badge badge-<?= strtolower($d['status']) ?>"><?= $d['status'] ?></span></td>
          <td style="display:flex;gap:4px">
            <a href="index.php?page=doctors&action=edit&id=<?= $d['id'] ?>" class="btn btn-outline btn-sm"><i class="fa fa-edit"></i></a>
            <a href="index.php?page=doctors&action=toggle&id=<?= $d['id'] ?>" class="btn btn-warning btn-sm"><i class="fa fa-power-off"></i></a>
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
    <div class="modal-header">Add Doctor <button class="close-btn" onclick="closeModal('modal-add')">&times;</button></div>
    <form method="POST" action="index.php?page=doctors&action=add">
    <div class="modal-body">
      <div class="row">
        <div class="col"><div class="form-group"><label>Full Name</label><input type="text" name="name" class="form-control" required></div></div>
        <div class="col"><div class="form-group"><label>Specialization</label><input type="text" name="specialization" class="form-control" required></div></div>
      </div>
      <div class="row">
        <div class="col"><div class="form-group"><label>Phone</label><input type="text" name="phone" class="form-control"></div></div>
        <div class="col"><div class="form-group"><label>Email</label><input type="email" name="email" class="form-control"></div></div>
      </div>
      <div class="form-group"><label>Available Days</label><input type="text" name="available_days" class="form-control" placeholder="e.g. Mon,Tue,Wed,Thu,Fri"></div>
      <div class="form-group"><label>Shift</label>
        <select name="shift" class="form-control"><option>Morning</option><option>Evening</option><option>Night</option></select>
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-outline" onclick="closeModal('modal-add')">Cancel</button>
      <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Add Doctor</button>
    </div>
    </form>
  </div>
</div>

<?php if($edit_doctor): ?>
<div class="modal-overlay open" id="modal-edit">
  <div class="modal">
    <div class="modal-header">Edit Doctor <button class="close-btn" onclick="location.href='index.php?page=doctors'">&times;</button></div>
    <form method="POST" action="index.php?page=doctors&action=edit">
    <input type="hidden" name="id" value="<?= $edit_doctor['id'] ?>">
    <div class="modal-body">
      <div class="row">
        <div class="col"><div class="form-group"><label>Full Name</label><input type="text" name="name" class="form-control" value="<?= htmlspecialchars($edit_doctor['name']) ?>" required></div></div>
        <div class="col"><div class="form-group"><label>Specialization</label><input type="text" name="specialization" class="form-control" value="<?= htmlspecialchars($edit_doctor['specialization']) ?>"></div></div>
      </div>
      <div class="row">
        <div class="col"><div class="form-group"><label>Phone</label><input type="text" name="phone" class="form-control" value="<?= $edit_doctor['phone'] ?>"></div></div>
        <div class="col"><div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" value="<?= $edit_doctor['email'] ?>"></div></div>
      </div>
      <div class="form-group"><label>Available Days</label><input type="text" name="available_days" class="form-control" value="<?= $edit_doctor['available_days'] ?>"></div>
      <div class="form-group"><label>Shift</label>
        <select name="shift" class="form-control">
          <?php foreach(['Morning','Evening','Night'] as $s): ?>
            <option <?= $edit_doctor['shift']===$s?'selected':'' ?>><?= $s ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="modal-footer">
      <a href="index.php?page=doctors" class="btn btn-outline">Cancel</a>
      <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Update</button>
    </div>
    </form>
  </div>
</div>
<?php endif; ?>

<?php require_once 'views/shared/footer.php'; ?>

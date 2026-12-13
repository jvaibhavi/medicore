<?php require_once 'views/shared/header.php'; ?>

<?php if($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
<?php if($error):   ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

<div class="page-header">
  <h5><i class="fa fa-users"></i> Patient Management</h5>
  <button class="btn btn-primary" onclick="openModal('modal-add')"><i class="fa fa-plus"></i> Add Patient</button>
</div>

<div class="card">
  <div class="card-header">
    <span>All Patients (<?= $patients->num_rows ?>)</span>
    <form method="GET" class="search-bar">
      <input type="hidden" name="page" value="patients">
      <input type="text" name="search" class="form-control" placeholder="Search name, ID, phone..." value="<?= htmlspecialchars($_GET['search']??'') ?>">
      <button type="submit" class="btn btn-outline btn-sm"><i class="fa fa-search"></i></button>
    </form>
  </div>
  <div class="table-responsive">
    <table>
      <thead><tr><th>Patient ID</th><th>Name</th><th>DOB</th><th>Gender</th><th>Blood</th><th>Phone</th><th>Actions</th></tr></thead>
      <tbody>
      <?php while($p = $patients->fetch_assoc()): ?>
        <tr>
          <td><span class="patient-badge"><?= $p['patient_id'] ?></span></td>
          <td><?= htmlspecialchars($p['name']) ?></td>
          <td><?= $p['dob'] ? date('d M Y',strtotime($p['dob'])) : '-' ?></td>
          <td><?= $p['gender'] ?></td>
          <td><span class="badge badge-confirmed"><?= $p['blood_group'] ?></span></td>
          <td><?= $p['phone'] ?></td>
          <td>
            <a href="index.php?page=patients&action=edit&id=<?= $p['id'] ?>" class="btn btn-outline btn-sm"><i class="fa fa-edit"></i></a>
            <a href="index.php?page=patients&action=delete&id=<?= $p['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this patient?')"><i class="fa fa-trash"></i></a>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Add Patient Modal -->
<div class="modal-overlay" id="modal-add">
  <div class="modal">
    <div class="modal-header">Add New Patient <button class="close-btn" onclick="closeModal('modal-add')">&times;</button></div>
    <form method="POST" action="index.php?page=patients&action=add">
    <div class="modal-body">
      <div class="row">
        <div class="col"><div class="form-group"><label>Full Name</label><input type="text" name="name" class="form-control" required></div></div>
        <div class="col"><div class="form-group"><label>Email (for login)</label><input type="email" name="email" class="form-control" required></div></div>
      </div>
      <div class="row">
        <div class="col"><div class="form-group"><label>Date of Birth</label><input type="date" name="dob" class="form-control"></div></div>
        <div class="col"><div class="form-group"><label>Gender</label><select name="gender" class="form-control"><option>Male</option><option>Female</option><option>Other</option></select></div></div>
      </div>
      <div class="row">
        <div class="col"><div class="form-group"><label>Blood Group</label><select name="blood_group" class="form-control"><option>A+</option><option>A-</option><option>B+</option><option>B-</option><option>O+</option><option>O-</option><option>AB+</option><option>AB-</option></select></div></div>
        <div class="col"><div class="form-group"><label>Phone</label><input type="text" name="phone" class="form-control"></div></div>
      </div>
      <div class="form-group"><label>Address</label><textarea name="address" class="form-control" rows="2"></textarea></div>
      <div class="form-group"><label>Medical History</label><textarea name="medical_history" class="form-control" rows="2"></textarea></div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-outline" onclick="closeModal('modal-add')">Cancel</button>
      <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save Patient</button>
    </div>
    </form>
  </div>
</div>

<?php if($edit_patient): ?>
<script>document.addEventListener('DOMContentLoaded',()=>openModal('modal-edit'));</script>
<div class="modal-overlay open" id="modal-edit">
  <div class="modal">
    <div class="modal-header">Edit Patient <button class="close-btn" onclick="closeModal('modal-edit')">&times;</button></div>
    <form method="POST" action="index.php?page=patients&action=edit">
    <input type="hidden" name="id" value="<?= $edit_patient['id'] ?>">
    <div class="modal-body">
      <div class="row">
        <div class="col"><div class="form-group"><label>Full Name</label><input type="text" name="name" class="form-control" value="<?= htmlspecialchars($edit_patient['name']) ?>" required></div></div>
        <div class="col"><div class="form-group"><label>Phone</label><input type="text" name="phone" class="form-control" value="<?= $edit_patient['phone'] ?>"></div></div>
      </div>
      <div class="row">
        <div class="col"><div class="form-group"><label>Date of Birth</label><input type="date" name="dob" class="form-control" value="<?= $edit_patient['dob'] ?>"></div></div>
        <div class="col"><div class="form-group"><label>Gender</label><select name="gender" class="form-control"><?php foreach(['Male','Female','Other'] as $g): ?><option <?= $edit_patient['gender']===$g?'selected':'' ?>><?= $g ?></option><?php endforeach; ?></select></div></div>
      </div>
      <div class="row">
        <div class="col"><div class="form-group"><label>Blood Group</label><select name="blood_group" class="form-control"><?php foreach(['A+','A-','B+','B-','O+','O-','AB+','AB-'] as $bg): ?><option <?= $edit_patient['blood_group']===$bg?'selected':'' ?>><?= $bg ?></option><?php endforeach; ?></select></div></div>
      </div>
      <div class="form-group"><label>Address</label><textarea name="address" class="form-control" rows="2"><?= htmlspecialchars($edit_patient['address']) ?></textarea></div>
      <div class="form-group"><label>Medical History</label><textarea name="medical_history" class="form-control" rows="2"><?= htmlspecialchars($edit_patient['medical_history']) ?></textarea></div>
    </div>
    <div class="modal-footer">
      <a href="index.php?page=patients" class="btn btn-outline">Cancel</a>
      <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Update</button>
    </div>
    </form>
  </div>
</div>
<?php endif; ?>

<?php require_once 'views/shared/footer.php'; ?>

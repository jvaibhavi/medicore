<?php require_once 'views/shared/header.php'; ?>

<?php if($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

<div class="page-header">
  <h5><i class="fa fa-pills"></i> Pharmacy & Stock</h5>
  <button class="btn btn-primary" onclick="openModal('modal-add')"><i class="fa fa-plus"></i> Add Medicine</button>
</div>

<?php if($low_stock->num_rows > 0): ?>
<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> <strong><?= $low_stock->num_rows ?> medicines</strong> are at or below minimum stock level. Please restock.</div>
<?php endif; ?>

<div class="card">
  <div class="card-header"><span>Medicine Inventory</span></div>
  <div class="table-responsive">
    <table>
      <thead><tr><th>Name</th><th>Category</th><th>Unit</th><th>Price</th><th>Stock</th><th>Min Stock</th><th>Actions</th></tr></thead>
      <tbody>
      <?php $medicines->data_seek(0); while($m = $medicines->fetch_assoc()):
        $pct = $m['min_stock'] > 0 ? min(100, round($m['stock_qty']/$m['min_stock']*50)) : 100;
        $low = $m['stock_qty'] <= $m['min_stock'];
      ?>
        <tr>
          <td><strong><?= htmlspecialchars($m['name']) ?></strong></td>
          <td><?= $m['category'] ?></td>
          <td><?= $m['unit'] ?></td>
          <td>₹<?= number_format($m['price'],2) ?></td>
          <td>
            <span style="font-weight:600;color:<?= $low?'#e74c3c':'#2ecc71' ?>"><?= $m['stock_qty'] ?></span>
            <div class="stock-bar-bg"><div class="stock-bar <?= $low?'low':'' ?>" style="width:<?= $pct ?>%"></div></div>
          </td>
          <td><?= $m['min_stock'] ?></td>
          <td style="display:flex;gap:4px">
            <button class="btn btn-outline btn-sm" onclick="openRestock(<?= $m['id'] ?>, '<?= addslashes($m['name']) ?>')"><i class="fa fa-plus-circle"></i> Restock</button>
            <a href="index.php?page=pharmacy&action=delete&id=<?= $m['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')"><i class="fa fa-trash"></i></a>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Add Medicine Modal -->
<div class="modal-overlay" id="modal-add">
  <div class="modal">
    <div class="modal-header">Add Medicine <button class="close-btn" onclick="closeModal('modal-add')">&times;</button></div>
    <form method="POST" action="index.php?page=pharmacy&action=add">
    <div class="modal-body">
      <div class="form-group"><label>Medicine Name</label><input type="text" name="name" class="form-control" required></div>
      <div class="row">
        <div class="col"><div class="form-group"><label>Category</label><input type="text" name="category" class="form-control" placeholder="e.g. Antibiotic"></div></div>
        <div class="col"><div class="form-group"><label>Unit</label><select name="unit" class="form-control"><option>Strip</option><option>Bottle</option><option>Injection</option><option>Capsule</option><option>Tablet</option></select></div></div>
      </div>
      <div class="row">
        <div class="col"><div class="form-group"><label>Price per Unit (₹)</label><input type="number" step="0.01" name="price" class="form-control" required></div></div>
        <div class="col"><div class="form-group"><label>Opening Stock</label><input type="number" name="stock_qty" class="form-control" value="0"></div></div>
        <div class="col"><div class="form-group"><label>Min Stock Alert</label><input type="number" name="min_stock" class="form-control" value="10"></div></div>
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-outline" onclick="closeModal('modal-add')">Cancel</button>
      <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Add Medicine</button>
    </div>
    </form>
  </div>
</div>

<!-- Restock Modal -->
<div class="modal-overlay" id="modal-restock">
  <div class="modal" style="max-width:360px">
    <div class="modal-header">Restock: <span id="restock-name"></span> <button class="close-btn" onclick="closeModal('modal-restock')">&times;</button></div>
    <form method="POST" action="index.php?page=pharmacy&action=restock">
    <input type="hidden" name="id" id="restock-id">
    <div class="modal-body">
      <div class="form-group"><label>Quantity to Add</label><input type="number" name="qty" class="form-control" min="1" value="50" required></div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-outline" onclick="closeModal('modal-restock')">Cancel</button>
      <button type="submit" class="btn btn-success"><i class="fa fa-plus"></i> Add Stock</button>
    </div>
    </form>
  </div>
</div>

<script>
function openRestock(id, name) {
  document.getElementById('restock-id').value = id;
  document.getElementById('restock-name').textContent = name;
  openModal('modal-restock');
}
</script>

<?php require_once 'views/shared/footer.php'; ?>

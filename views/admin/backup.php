<?php require_once 'views/shared/header.php'; ?>

<?php if($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
<?php if($error):   ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="page-header">
  <h5><i class="fa fa-database"></i> Database Backup</h5>
  <form method="POST" action="index.php?page=backup&action=create" style="margin:0">
    <button type="submit" class="btn btn-primary"><i class="fa fa-plus"></i> Create Backup Now</button>
  </form>
</div>

<div class="card">
  <div class="card-header"><span>Saved Backups (latest <?= BACKUP_KEEP ?> are kept)</span></div>
  <div class="table-responsive">
    <table>
      <thead><tr><th>File</th><th>Size</th><th>Created</th><th>Actions</th></tr></thead>
      <tbody>
      <?php if (!$backups): ?>
        <tr><td colspan="4" style="text-align:center;color:#888">No backups yet.</td></tr>
      <?php endif; ?>
      <?php foreach ($backups as $b): ?>
        <tr>
          <td><strong><?= htmlspecialchars($b['name']) ?></strong></td>
          <td><?= number_format($b['size'] / 1024, 1) ?> KB</td>
          <td><?= date('d M Y, h:i A', $b['time']) ?></td>
          <td style="display:flex;gap:4px">
            <a href="index.php?page=backup&action=download&file=<?= urlencode($b['name']) ?>" class="btn btn-outline btn-sm"><i class="fa fa-download"></i> Download</a>
            <form method="POST" action="index.php?page=backup&action=delete" style="margin:0" onsubmit="return confirm('Delete this backup?')">
              <input type="hidden" name="file" value="<?= htmlspecialchars($b['name']) ?>">
              <button type="submit" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i> Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once 'views/shared/footer.php'; ?>

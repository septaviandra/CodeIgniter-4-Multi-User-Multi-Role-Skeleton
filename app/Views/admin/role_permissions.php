<h3>Role Permissions</h3>
<?php $perms = session()->get('user_permissions') ?? []; ?>
<?php if (!in_array('manage_roles', $perms)): ?>
  <div class="alert alert-warning">Anda tidak memiliki akses untuk mengelola role permissions.</div>
<?php else: ?>
<p>Pilih role, centang permission yang ingin diberikan, lalu simpan.</p>

<form method="post" action="/admin/saveRolePermissions">
  <div class="mb-3">
    <label>Role</label>
    <select id="roleSelect" name="role_id" class="form-control">
      <?php foreach($roles as $r): ?>
        <option value="<?= $r['id'] ?>"><?= esc($r['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>

  <div id="permList" class="mb-3">
    <?php foreach($permissions as $p): ?>
      <div class="form-check">
        <input class="form-check-input perm-checkbox" type="checkbox" name="permissions[]" value="<?= $p['id'] ?>" id="perm_<?= $p['id'] ?>">
        <label class="form-check-label" for="perm_<?= $p['id'] ?>"><?= esc($p['name']) ?> - <?= esc($p['description']) ?></label>
      </div>
    <?php endforeach; ?>
  </div>

  <button class="btn btn-primary">Simpan</button>
</form>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function(){
  const assignments = <?= json_encode($assignments ?? []) ?>;
  const roleSelect = document.getElementById('roleSelect');
  function refresh(){
    const roleId = roleSelect.value;
    // uncheck all
    document.querySelectorAll('.perm-checkbox').forEach(cb => cb.checked = false);
    if (assignments[roleId]) {
      assignments[roleId].forEach(pid => {
        const el = document.getElementById('perm_' + pid);
        if (el) el.checked = true;
      });
    }
  }
  roleSelect.addEventListener('change', refresh);
  refresh();
});
</script>

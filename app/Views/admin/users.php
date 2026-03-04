<h3>Manage Users</h3>
<?php $perms = session()->get('user_permissions') ?? []; ?>
<?php if (in_array('manage_users', $perms)): ?>
<div class="mb-3">
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalAddUser">Tambah User</button>
    <a href="/admin/export-users-excel" class="btn btn-info">Export Excel</a>
    <a href="/admin/export-users-pdf" class="btn btn-warning">Export PDF</a>
</div>
<?php endif; ?>
<table class="table table-striped" id="tblUsers">
    <thead><tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th></tr></thead>
    <tbody>
    <?php foreach($users as $u): ?>
        <tr>
            <td><?= esc($u['id']) ?></td>
            <td><?= esc($u['username']) ?></td>
            <td><?= esc($u['email']) ?></td>
            <td><?= esc($u['role_id']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<!-- Modal add user -->
<div class="modal fade" id="modalAddUser" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" action="/admin/saveUser">
      <div class="modal-header"><h5 class="modal-title">Tambah User</h5></div>
      <div class="modal-body">
        <div class="mb-3"><label>Username</label><input name="username" class="form-control"></div>
        <div class="mb-3"><label>Email</label><input name="email" class="form-control"></div>
        <div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control"></div>
        <div class="mb-3"><label>Role</label>
            <select name="role_id" class="form-control select2">
                <?php foreach($roles as $r): ?>
                    <option value="<?= $r['id'] ?>"><?= esc($r['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
      </div>
      <div class="modal-footer"><button class="btn btn-primary">Simpan</button></div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
    if (typeof $ !== 'undefined' && $.fn.DataTable) {
        $('#tblUsers').DataTable();
    }
    if (typeof $ !== 'undefined' && $.fn.select2) {
        $('.select2').select2();
    }
});
</script>
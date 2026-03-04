<h3>Manage Roles</h3>
<?php $perms = session()->get('user_permissions') ?? []; ?>
<?php if (in_array('manage_roles', $perms)): ?>
<div class="mb-3">
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalAddRole">Tambah Role</button>
    <a href="/admin/export-roles-excel" class="btn btn-info">Export Excel</a>
    <a href="/admin/export-roles-pdf" class="btn btn-warning">Export PDF</a>
</div>
<?php endif; ?>
<table class="table table-striped" id="tblRoles">
    <thead><tr><th>ID</th><th>Name</th><th>Description</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach($roles as $r): ?>
        <tr>
            <td><?= esc($r['id']) ?></td>
            <td><?= esc($r['name']) ?></td>
            <td><?= esc($r['description']) ?></td>
            <td>
                <?php if (in_array('manage_roles', $perms)): ?>
                <form method="post" action="/admin/deleteRole/<?= $r['id'] ?>" style="display:inline">
                  <button class="btn btn-danger btn-sm">Delete</button>
                </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<!-- Modal add role -->
<div class="modal fade" id="modalAddRole" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" action="/admin/saveRole">
      <div class="modal-header"><h5 class="modal-title">Tambah Role</h5></div>
      <div class="modal-body">
        <div class="mb-3"><label>Name</label><input name="name" class="form-control"></div>
        <div class="mb-3"><label>Description</label><input name="description" class="form-control"></div>
      </div>
      <div class="modal-footer"><button class="btn btn-primary">Simpan</button></div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
    if (typeof $ !== 'undefined' && $.fn.DataTable) {
        $('#tblRoles').DataTable();
    }
});
</script>
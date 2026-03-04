<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($title) ? $title : 'App' ?></title>
    <link rel="stylesheet" href="/assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/vendor/datatables/datatables.min.css">
    <link rel="stylesheet" href="/assets/vendor/select2/css/select2.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <a class="navbar-brand" href="/">CI MultiRole</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
        <?php $perms = session()->get('user_permissions') ?? []; ?>
        <?php if (in_array('manage_users', $perms)): ?>
          <li class="nav-item"><a class="nav-link" href="/admin/users">Users</a></li>
        <?php endif; ?>
        <?php if (in_array('manage_roles', $perms)): ?>
          <li class="nav-item"><a class="nav-link" href="/admin/roles">Roles</a></li>
          <li class="nav-item"><a class="nav-link" href="/admin/role-permissions">Role Permissions</a></li>
        <?php endif; ?>
        </ul>
      <ul class="navbar-nav ms-auto">
        <?php if (isset($perms) && in_array('manage_roles', $perms)): ?>
            <li class="nav-item"><a class="nav-link" href="/admin/audit-logs">Audit Logs</a></li>
        <?php endif; ?>
        <li class="nav-item"><a class="nav-link" href="/auth/logout">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>
<div class="container mt-4">

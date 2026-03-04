<?php
namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use App\Models\PermissionModel;
use App\Models\RolePermissionModel;

class ViewPermissionsFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $session->remove('user_permissions');
        if (!$session->get('isLoggedIn')) return;

        $user = $session->get('user');
        if (!$user || !isset($user['role_id'])) return;

        $roleId = (int)$user['role_id'];

        $rpModel = new RolePermissionModel();
        $permModel = new PermissionModel();

        $rows = $rpModel->where('role_id', $roleId)->findAll();
        $perms = [];
        foreach ($rows as $r) {
            $p = $permModel->find((int)$r['permission_id']);
            if ($p) $perms[] = $p['name'];
        }
        $session->set('user_permissions', $perms);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // no-op
    }
}

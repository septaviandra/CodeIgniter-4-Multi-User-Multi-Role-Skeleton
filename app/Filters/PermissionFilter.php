<?php
namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use App\Models\PermissionModel;
use App\Models\RolePermissionModel;

class PermissionFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/auth/login');
        }

        // $arguments may be a single string like 'manage_users' or an array
        if (!$arguments) return;

        $permNames = is_array($arguments) ? $arguments : preg_split('/[,]/', $arguments);

        $user = $session->get('user');
        if (!$user) return redirect()->to('/auth/login');

        $roleId = isset($user['role_id']) ? (int)$user['role_id'] : 0;
        if ($roleId <= 0) {
            $response = service('response');
            $response->setStatusCode(403);
            echo view('errors/forbidden');
            return $response;
        }

        $permModel = new PermissionModel();
        $rpModel = new RolePermissionModel();

        // Collect permission ids for names
        $permIds = [];
        foreach ($permNames as $pn) {
            $p = $permModel->where('name', trim($pn))->first();
            if ($p) $permIds[] = $p['id'];
        }

        if (empty($permIds)) {
            $response = service('response');
            $response->setStatusCode(403);
            echo view('errors/forbidden');
            return $response;
        }

        // check if role has at least one of the permissions
        $has = false;
        foreach ($permIds as $pid) {
            $row = $rpModel->where('role_id', $roleId)->where('permission_id', $pid)->first();
            if ($row) { $has = true; break; }
        }

        if (!$has) {
            $response = service('response');
            $response->setStatusCode(403);
            echo view('errors/forbidden');
            return $response;
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // no-op
    }
}

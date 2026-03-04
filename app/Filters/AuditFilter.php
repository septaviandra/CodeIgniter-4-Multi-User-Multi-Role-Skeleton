<?php
namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use App\Models\AuditLogModel;

class AuditFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Only log POST/DELETE (modifications)
        if (!in_array($request->getMethod(), ['POST', 'DELETE'])) {
            return;
        }

        $session = session();
        $user = $session->get('user');
        $userId = $user ? (int)$user['id'] : null;

        $route = $request->getPath();
        $post = $request->getPost();

        // Determine action from route
        if (strpos($route, 'saveUser') !== false) {
            $action = 'CREATE_USER';
            $table = 'users';
        } elseif (strpos($route, 'saveRole') !== false) {
            $action = 'CREATE_ROLE';
            $table = 'roles';
        } elseif (strpos($route, 'editRole') !== false) {
            $action = 'UPDATE_ROLE';
            $table = 'roles';
        } elseif (strpos($route, 'deleteRole') !== false) {
            $action = 'DELETE_ROLE';
            $table = 'roles';
        } elseif (strpos($route, 'saveRolePermissions') !== false) {
            $action = 'UPDATE_ROLE_PERMISSIONS';
            $table = 'role_permissions';
        } else {
            return;
        }

        // Log to audit_logs
        $auditModel = new AuditLogModel();
        $auditModel->insert([
            'user_id' => $userId,
            'action' => $action,
            'table_name' => $table,
            'record_id' => isset($post['role_id']) ? (int)$post['role_id'] : null,
            'old_values' => json_encode([]),
            'new_values' => json_encode($post),
            'ip_address' => $request->getIPAddress(),
        ]);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // no-op
    }
}

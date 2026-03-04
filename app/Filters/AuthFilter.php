<?php
namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use App\Models\RoleModel;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/auth/login');
        }

        // optional role check: if arguments provided, ensure user's role matches one of them
        if ($arguments && is_array($arguments) && count($arguments) > 0) {
            $user = $session->get('user');
            if (!$user) {
                return redirect()->to('/auth/login');
            }

            $roleModel = new RoleModel();
            $userRoleId = isset($user['role_id']) ? (int)$user['role_id'] : 0;

            $allowed = false;
            foreach ($arguments as $arg) {
                // if numeric argument, compare by id
                if (is_numeric($arg)) {
                    if ($userRoleId === (int)$arg) { $allowed = true; break; }
                } else {
                    // treat argument as role name; lookup role id by name
                    $role = $roleModel->where('name', $arg)->first();
                    if ($role && isset($role['id']) && $userRoleId === (int)$role['id']) { $allowed = true; break; }
                }
            }

            if (!$allowed) {
                $response = service('response');
                $response->setStatusCode(403);
                echo view('errors/forbidden');
                return $response;
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // no-op
    }
}

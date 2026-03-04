<?php
namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UserModel;
use App\Models\RoleModel;
use App\Models\PermissionModel;
use App\Models\RolePermissionModel;

class Admin extends Controller
{
    protected $userModel;
    protected $roleModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->roleModel = new RoleModel();
    }

    protected function authorize()
    {
        $s = session();
        if (!$s->get('isLoggedIn')) {
            return redirect()->to('/auth/login');
        }
    }

    public function index()
    {
        $this->authorize();
        $data['title'] = 'Admin Dashboard';
        echo view('layout/header', $data);
        echo view('admin/index', $data);
        echo view('layout/footer');
    }

    public function users()
    {
        $this->authorize();
        $data['title'] = 'Manage Users';
        $data['users'] = $this->userModel->findAll();
        $data['roles'] = $this->roleModel->findAll();
        echo view('layout/header', $data);
        echo view('admin/users', $data);
        echo view('layout/footer');
    }

    public function saveUser()
    {
        $this->authorize();
        $post = $this->request->getPost();
        $data = [
            'username' => $post['username'],
            'email' => $post['email'],
            'password' => password_hash($post['password'], PASSWORD_DEFAULT),
            'role_id' => $post['role_id']
        ];
        $this->userModel->insert($data);
        return redirect()->to('/admin/users');
    }

    public function roles()
    {
        $this->authorize();
        $data['title'] = 'Manage Roles';
        $data['roles'] = $this->roleModel->findAll();
        echo view('layout/header', $data);
        echo view('admin/roles', $data);
        echo view('layout/footer');
    }

    public function saveRole()
    {
        $this->authorize();
        $post = $this->request->getPost();
        $data = ['name' => $post['name'], 'description' => $post['description']];
        $this->roleModel->insert($data);
        return redirect()->to('/admin/roles');
    }

    public function editRole($id)
    {
        $this->authorize();
        $post = $this->request->getPost();
        $data = ['name' => $post['name'], 'description' => $post['description']];
        $this->roleModel->update($id, $data);
        return redirect()->to('/admin/roles');
    }

    public function deleteRole($id)
    {
        $this->authorize();
        $this->roleModel->delete($id);
        return redirect()->to('/admin/roles');
    }

    // Role permissions UI
    public function rolePermissions()
    {
        $this->authorize();
        $permModel = new PermissionModel();
        $rpModel = new RolePermissionModel();

        $data['title'] = 'Role Permissions';
        $data['roles'] = $this->roleModel->findAll();
        $data['permissions'] = $permModel->findAll();
        // load existing assignments into map role_id => [perm_id]
        $assignments = [];
        $rows = $rpModel->findAll();
        foreach ($rows as $r) {
            $assignments[$r['role_id']][] = $r['permission_id'];
        }
        $data['assignments'] = $assignments;

        echo view('layout/header', $data);
        echo view('admin/role_permissions', $data);
        echo view('layout/footer');
    }

    public function saveRolePermissions()
    {
        $this->authorize();
        $post = $this->request->getPost();
        $roleId = isset($post['role_id']) ? (int)$post['role_id'] : 0;
        $perms = isset($post['permissions']) ? $post['permissions'] : [];

        $rpModel = new RolePermissionModel();
        // remove existing
        $rpModel->where('role_id', $roleId)->delete();
        // insert new
        foreach ($perms as $p) {
            $rpModel->insert(['role_id' => $roleId, 'permission_id' => (int)$p]);
        }
        return redirect()->to('/admin/role-permissions');
    }

    // Export users to Excel
    public function exportUsersExcel()
    {
        $this->authorize();
        $users = $this->userModel->findAll();
        
        $data = [];
        foreach ($users as $u) {
            $data[] = [
                'id' => $u['id'],
                'username' => $u['username'],
                'email' => $u['email'],
                'role_id' => $u['role_id'],
                'created_at' => $u['created_at']
            ];
        }

        helper('export');
        ExportHelper::exportToExcel(
            'users_' . date('Y-m-d_His') . '.xlsx',
            ['A' => 'ID', 'B' => 'Username', 'C' => 'Email', 'D' => 'Role ID', 'E' => 'Created At'],
            $data
        );
    }

    // Export roles to Excel
    public function exportRolesExcel()
    {
        $this->authorize();
        $roles = $this->roleModel->findAll();
        
        $data = [];
        foreach ($roles as $r) {
            $data[] = [
                'id' => $r['id'],
                'name' => $r['name'],
                'description' => $r['description'],
                'created_at' => $r['created_at']
            ];
        }

        helper('export');
        ExportHelper::exportToExcel(
            'roles_' . date('Y-m-d_His') . '.xlsx',
            ['A' => 'ID', 'B' => 'Name', 'C' => 'Description', 'D' => 'Created At'],
            $data
        );
    }

    // Export users to PDF
    public function exportUsersPdf()
    {
        $this->authorize();
        $users = $this->userModel->findAll();
        
        $data['title'] = 'Users Report';
        $data['users'] = $users;
        
        $html = view('admin/export_users_pdf', $data);
        
        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream('users_' . date('Y-m-d_His') . '.pdf', ['Attachment' => true]);
        exit;
    }

    // Export roles to PDF
    public function exportRolesPdf()
    {
        $this->authorize();
        $roles = $this->roleModel->findAll();
        
        $data['title'] = 'Roles Report';
        $data['roles'] = $roles;
        
        $html = view('admin/export_roles_pdf', $data);
        
        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream('roles_' . date('Y-m-d_His') . '.pdf', ['Attachment' => true]);
        exit;
    }
}

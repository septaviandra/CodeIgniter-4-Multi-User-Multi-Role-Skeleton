<?php
namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\AuditLogModel;

class AuditLog extends Controller
{
    protected $auditModel;

    public function __construct()
    {
        $this->auditModel = new AuditLogModel();
    }

    protected function authorize()
    {
        $s = session();
        if (!$s->get('isLoggedIn')) {
            return redirect()->to('/auth/login');
        }
    }

    public function logs()
    {
        $this->authorize();
        // Only admin (role_id = 1) can view audit logs
        $user = session()->get('user');
        if ((int)$user['role_id'] !== 1) {
            return redirect()->to('/admin')->with('error', 'Unauthorized');
        }

        $data['title'] = 'Audit Logs';
        $data['logs'] = $this->auditModel->orderBy('created_at', 'DESC')->findAll(100);

        echo view('layout/header', $data);
        echo view('admin/audit_logs', $data);
        echo view('layout/footer');
    }
}

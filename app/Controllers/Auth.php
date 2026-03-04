<?php
namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UserModel;

class Auth extends Controller
{
    public function login()
    {
        helper(['form']);
        $data['title'] = 'Login';
        echo view('layout/header', $data);
        echo view('auth/login');
        echo view('layout/footer');
    }

    public function attempt()
    {
        $session = session();
        $model = new UserModel();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $model->where('username', $username)->first();
        if (!$user) {
            return redirect()->back()->with('error', 'User tidak ditemukan');
        }

        if (password_verify($password, $user['password'])) {
            $session->set('isLoggedIn', true);
            $session->set('user', [
                'id' => $user['id'],
                'username' => $user['username'],
                'role_id' => $user['role_id']
            ]);
            return redirect()->to('/admin');
        }

        return redirect()->back()->with('error', 'Kredensial salah');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}

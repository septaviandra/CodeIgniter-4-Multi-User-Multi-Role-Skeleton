<?php
namespace App\Controllers;

use CodeIgniter\Controller;

class Home extends Controller
{
    public function index()
    {
        $data['title'] = 'Dashboard';
        echo view('layout/header', $data);
        echo view('home/dashboard', $data);
        echo view('layout/footer');
    }
}

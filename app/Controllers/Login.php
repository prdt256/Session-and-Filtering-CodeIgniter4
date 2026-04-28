<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Router\Attributes\Restrict;

class Login extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Login'
        ];

        return view('v_login', $data);
    }

    function auth()
    {
        $d_email = "pengguna@waduh.com";
        $d_password = 'admin123';
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('paswd');
        
        if ($d_email == $email AND $d_password == $password)
        {
            $dataUser = [
                'userid' => 1,
                'email' => $email,
                'isloggedin' => true
            ];

            session()->set($dataUser);
            session()->set('member', 'premium');
            redirect()->to('/');
        }
        else 
        {
            echo 'User not found';
        }

        return view('v_home');
    }
}

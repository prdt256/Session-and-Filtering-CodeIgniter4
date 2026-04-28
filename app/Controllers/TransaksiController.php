<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class TransaksiController extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Beranda',
            'conten' => view('default')
        ];
        return view('v_keranjang');
    }
}

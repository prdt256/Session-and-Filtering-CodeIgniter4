<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ProdukController extends BaseController
{
    public function index()
    {
        return view('v_produk');
    }

    public function produk()
    {
        $produk = [
            'Nama : ' => 'Laptop',
            'Haraga  : ' => 1200000
        ];
        return view('v_produk' + 'default');        
    }
}

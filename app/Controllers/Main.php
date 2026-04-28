<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Main extends BaseController
{
    public function index($name = null)
    {
        $text = "<h1>Halo Dunia</h1>";
        if(is_null($name)){
            $text = "Halo".$text." ".$this->angka(10);
        }
        echo "<h1>Waduh</h1>";
    }

    function angka ($angka){
        return $angka*$angka;
    }
}

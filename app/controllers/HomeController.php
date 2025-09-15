<?php

namespace App\Controllers;

use App\Core\Controller;

class HomeController extends Controller
{
    public function index()
    {
        $name = 'Samuel';
        $idade = 32;
        $this->view('home/index', ['name' => $name, 'idade' => $idade]);
    }
}

<?php
require_once __DIR__ . '/../core/Controller.php';

class HomeController extends Controller
{
    public function index()
    {
        $name = 'Samuel';
        $idade = 32;
        $this->view('home/index', ['name' => $name, 'idade' => $idade]);
    }
}

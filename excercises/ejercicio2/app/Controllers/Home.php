<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function index(): string
    {
        return view('welcome_message');
    }

    public function hello_world(): string
    {
        $builder = $this->db->table('Usuarios');
        $query   = $builder->get();
        
        $data = [
            'usuarios' => $query->getResult()
        ];
        return view('hello_world', $data);
    }
}

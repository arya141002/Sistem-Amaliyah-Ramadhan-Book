<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $data['view'] = 'dashboard';
        return view('layout/index', $data);
    }
}

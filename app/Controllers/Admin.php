<?php

namespace App\Controllers;

class Admin extends BaseController
{

    protected $helpers = ['url'];
    public function index()
    {
        return view('admin/admin_dashboard');
    }
}


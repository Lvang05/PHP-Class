<?php

namespace App\Controllers;

class Admin extends BaseController
{
    public function index(): string
    {
        return view('welcome_admin');
    }
    public function manage_marathon()
    {
        return view('manage_marathon');
    }
}
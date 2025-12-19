<?php

namespace App\Controllers;

class Profile extends BaseController
{
    public function index()
    {
        return view('templates/header')
            . view('profile')
            . view('templates/footer');
    }
}

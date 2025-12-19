<?php

namespace App\Controllers;

class Program extends BaseController
{
    public function index()
    {

        helper('url'); // <--- WAJIB agar base_url() bisa jalan

        return view('templates/header')
            . view('program')
            . view('templates/footer');
    }
}

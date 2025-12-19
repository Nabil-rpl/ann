<?php

namespace App\Controllers;

class Pendaftaran extends BaseController
{
    public function index()
    {

        helper('url'); // <--- WAJIB agar base_url() bisa jalan

        return view('templates/header')
            . view('pendaftaran')
            . view('templates/footer');
    }
}

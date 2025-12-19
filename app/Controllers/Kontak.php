<?php

namespace App\Controllers;

class Kontak extends BaseController
{
    public function index()
    {

        helper('url'); // <--- WAJIB agar base_url() bisa jalan

        return view('templates/header')
            . view('kontak')
            . view('templates/footer');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view("home");
    }
}

// {
//     public function index()
//     {
//         return 'ini adalah halaman home dari HomeController';
//     }
//     public function product($id)
//     {
//         return 'ini adalah halaman produk dengan id  ' . $id;
//     }

// }


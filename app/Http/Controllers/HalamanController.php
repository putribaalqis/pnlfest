<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HalamanController extends Controller
{
    public function tentang()
    {
        return view('tentang');
    }

    public function hubungi()
    {
        return view('hubungi');
    }
}
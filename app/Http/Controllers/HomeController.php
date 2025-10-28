<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // resources/views/index.blade.php (və ya home/index.blade.php) qaytarır
        return view('Wallox.index'); // əgər faylı home/index.blade.php qoyacaqsansa: return view('home.index');
    }
}

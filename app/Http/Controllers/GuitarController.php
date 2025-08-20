<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GuitarController extends Controller
{
    public function index()
    {
        return view('guitar.index');
    }
}

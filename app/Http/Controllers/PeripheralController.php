<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PeripheralController extends Controller
{
    public function index()
    {
        return view('libraryparts.peripheral');
    }
}
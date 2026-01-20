<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index() {
        // Tampilan ini bisa diakses siapa saja (tanpa login)
        return view('welcome'); 
    }
}
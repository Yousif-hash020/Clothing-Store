<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    // Home page
    public function home()
    {
        return view('welcome');
    }

    // Authentication pages
    public function login()
    {
        return view('login');
    }

    public function signup()
    {
        return view('signup');
    }

    // Main pages
    public function product()
    {
        return view('product');
    }

    public function checkout()
    {
        return view('checkout');
    }

    // Category pages
    public function mens()
    {
        return view('men\'s');
    }

    public function womens()
    {
        return view('women\'s');
    }

    public function child()
    {
        return view('child');
    }

    public function accessories()
    {
        return view('accessaries');
    }
}

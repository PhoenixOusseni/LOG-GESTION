<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function authentification()
    {
        return view('clients.auth');
    }

    public function auth_admin()
    {
        return view('login-admin');
    }

    public function inscription()
    {
        return view('clients.inscription');
    }

    public function home()
    {
        return view('clients.pages.home');
    }

    public function dashboard()
    {
        return view('pages.dashboard');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    public function home()
    {
        return view('website.home');
    }

    public function features()
    {
        return view('website.features');
    }

    public function about()
    {
        return view('website.about');
    }

    public function contact()
    {
        return view('website.contact');
    }

    public function faq()
    {
        return view('website.faq');
    }

    public function register()
    {
        return view('website.register');
    }

    public function registerSuccess($applicationId = null)
    {
        return view('website.register-success', compact('applicationId'));
    }

    public function verifyEmail($applicationId)
    {
        return view('auth.verify-email', compact('applicationId'));
    }

    public function login()
    {
        return view('auth.login');
    }
}

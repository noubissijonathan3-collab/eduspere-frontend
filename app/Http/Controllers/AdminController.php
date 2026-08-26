<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function applications()
    {
        return view('admin.applications');
    }

    public function applicationDetail($applicationId)
    {
        return view('admin.application-detail', compact('applicationId'));
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SchoolController extends Controller
{
    public function dashboard()
    {
        return view('school.dashboard');
    }

    public function configuration(Request $request, $item = null)
    {
        $allowed = ['schoolProfile', 'academicCalendar', 'structure', 'gradingSystem', 'reportCard', 'fees', 'roles', 'notifications'];
        if ($item && !in_array($item, $allowed)) {
            $item = 'schoolProfile';
        }
        return view('school.configuration', compact('item'));
    }

    public function departments()
    {
        return view('school.departments');
    }

    public function classes()
    {
        return view('school.classes');
    }

    public function subjects()
    {
        return view('school.subjects');
    }

    public function teachers()
    {
        return view('school.teachers');
    }

    public function reportCards()
    {
        return view('school.report-cards');
    }
}

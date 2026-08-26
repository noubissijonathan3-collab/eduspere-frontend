@extends('layouts.student')

@section('title', 'Student Dashboard')

@section('content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Student Dashboard</h1>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-gray-200 p-5"><p class="text-sm text-gray-500">Attendance</p><p class="text-2xl font-bold text-gray-900 mt-1">—</p></div>
        <div class="bg-white rounded-xl border border-gray-200 p-5"><p class="text-sm text-gray-500">Average Score</p><p class="text-2xl font-bold text-gray-900 mt-1">—</p></div>
        <div class="bg-white rounded-xl border border-gray-200 p-5"><p class="text-sm text-gray-500">Next Exam</p><p class="text-2xl font-bold text-gray-900 mt-1">—</p></div>
        <div class="bg-white rounded-xl border border-gray-200 p-5"><p class="text-sm text-gray-500">Fee Balance</p><p class="text-2xl font-bold text-gray-900 mt-1">—</p></div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-8 text-center">
        <p class="text-gray-400 text-lg">Student portal coming soon.</p>
        <p class="text-gray-400 text-sm mt-1">View your attendance, results, timetable, and fee information.</p>
    </div>
</div>
@endsection

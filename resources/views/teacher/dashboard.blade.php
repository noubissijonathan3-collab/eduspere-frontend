@extends('layouts.teacher')

@section('title', 'Teacher Dashboard')

@section('content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Teacher Dashboard</h1>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-gray-200 p-5"><p class="text-sm text-gray-500">My Classes</p><p class="text-2xl font-bold text-gray-900 mt-1">—</p></div>
        <div class="bg-white rounded-xl border border-gray-200 p-5"><p class="text-sm text-gray-500">Subjects</p><p class="text-2xl font-bold text-gray-900 mt-1">—</p></div>
        <div class="bg-white rounded-xl border border-gray-200 p-5"><p class="text-sm text-gray-500">Students</p><p class="text-2xl font-bold text-gray-900 mt-1">—</p></div>
        <div class="bg-white rounded-xl border border-gray-200 p-5"><p class="text-sm text-gray-500">Pending Tasks</p><p class="text-2xl font-bold text-gray-900 mt-1">—</p></div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-8 text-center">
        <p class="text-gray-400 text-lg">Teacher portal coming soon.</p>
        <p class="text-gray-400 text-sm mt-1">Manage classes, attendance, assessments, and student performance.</p>
    </div>
</div>
@endsection

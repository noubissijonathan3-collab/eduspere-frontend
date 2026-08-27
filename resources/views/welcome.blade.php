@extends('layouts.app')

@section('title', 'EduSphere - Cloud-Based School Management Platform')

@section('content')
<div class="min-h-screen flex flex-col items-center justify-center bg-gradient-to-br from-blue-600 to-indigo-800">
    <div class="text-center px-6">
        <h1 class="text-5xl font-bold text-white mb-4">EduSphere</h1>
        <p class="text-xl text-blue-200 mb-8">Cloud-Based School Management Platform</p>
        <div class="space-x-4">
            <a href="{{ route('login') }}" class="inline-block bg-white text-blue-600 font-semibold px-8 py-3 rounded-lg hover:bg-blue-50 transition">
                Sign In
            </a>
            <a href="{{ route('register') }}" class="inline-block bg-transparent border-2 border-white text-white font-semibold px-8 py-3 rounded-lg hover:bg-white hover:text-blue-600 transition">
                Register School
            </a>
        </div>
    </div>
</div>
@endsection

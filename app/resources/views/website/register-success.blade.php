@extends('layouts.website')

@section('title', 'Registration Complete - EduSphere')

@section('content')
<section class="min-h-[calc(100vh-8rem)] flex items-center justify-center py-16 bg-gray-50">
    <div class="max-w-2xl w-full mx-auto px-4">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 lg:p-12 text-center">
            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>

            <h1 class="text-3xl font-bold text-gray-900 mb-2">Registration Complete!</h1>
            <p class="text-gray-600 mb-8">Your school has been registered successfully. You can now log in to access your school workspace.</p>

            @if ($applicationId)
                <div class="bg-blue-50 border border-blue-200 rounded-xl p-5 mb-8 inline-block">
                    <p class="text-sm text-blue-600 font-medium mb-1">Application ID</p>
                    <p class="text-2xl font-bold text-blue-800 font-mono">{{ $applicationId }}</p>
                </div>
            @endif

            <div class="bg-blue-50 border border-blue-200 rounded-xl p-6 mb-8 text-left">
                <h2 class="font-semibold text-gray-900 mb-2 text-center">Next Step</h2>
                <p class="text-sm text-gray-600 text-center">Log in with the administrator email and password you provided during registration. Your school workspace will be created automatically on your first login.</p>
            </div>

            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('login') }}" class="bg-blue-600 text-white px-8 py-2.5 rounded-lg font-semibold hover:bg-blue-700 transition shadow-lg">Log In Now</a>
                <a href="{{ route('home') }}" class="bg-gray-100 text-gray-700 px-8 py-2.5 rounded-lg font-semibold hover:bg-gray-200 transition">Return to Home</a>
            </div>
        </div>
    </div>
</section>
@endsection

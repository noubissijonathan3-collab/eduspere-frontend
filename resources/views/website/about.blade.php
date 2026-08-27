@extends('layouts.website')

@section('title', 'About Us - EduSphere')

@section('content')
<section class="bg-gradient-to-br from-blue-600 to-indigo-800 py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl sm:text-5xl font-bold text-white">About EduSphere</h1>
        <p class="mt-4 text-xl text-blue-100 max-w-3xl mx-auto">Empowering educational institutions with modern technology for efficient school management.</p>
    </div>
</section>

<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto">
            <h2 class="text-3xl font-bold text-gray-900 mb-6">Our Story</h2>
            <p class="text-gray-600 leading-relaxed mb-4">EduSphere was born from a simple observation: schools spend too much time on administrative tasks and not enough time on education. Paper-based systems, disconnected spreadsheets, and outdated software were making it harder for educators to focus on what truly matters — teaching and student development.</p>
            <p class="text-gray-600 leading-relaxed mb-4">Our founding team, with decades of combined experience in education and technology, set out to build a platform that would fundamentally change how schools operate. We envisioned a system that was powerful enough for large institutions yet simple enough for small schools, secure enough for sensitive data yet accessible from anywhere, and flexible enough to adapt to different educational systems worldwide.</p>
            <p class="text-gray-600 leading-relaxed">Today, EduSphere serves hundreds of schools and thousands of students, teachers, and parents across multiple countries. We continue to innovate and expand our platform based on feedback from the educational community.</p>
        </div>
    </div>
</section>

<section class="py-16 lg:py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12 max-w-4xl mx-auto">
            <div class="text-center">
                <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Our Vision</h3>
                <p class="text-gray-600 text-sm leading-relaxed">To become a leading cloud-based education management platform that transforms how educational institutions operate worldwide.</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Our Mission</h3>
                <p class="text-gray-600 text-sm leading-relaxed">To provide educational institutions with a secure, reliable, and user-friendly platform that simplifies school management through modern technology.</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Our Commitment</h3>
                <p class="text-gray-600 text-sm leading-relaxed">We are committed to continuous improvement, data security, customer success, and delivering a platform that educators genuinely enjoy using.</p>
            </div>
        </div>
    </div>
</section>

<section class="py-16 lg:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-gray-900 text-center mb-12">Our Core Values</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center p-6">
                <h3 class="font-bold text-gray-900 mb-2">Simplicity</h3>
                <p class="text-gray-600 text-sm">Intuitive interfaces designed for users of all technical skill levels.</p>
            </div>
            <div class="text-center p-6">
                <h3 class="font-bold text-gray-900 mb-2">Security</h3>
                <p class="text-gray-600 text-sm">Enterprise-grade protection for sensitive educational data.</p>
            </div>
            <div class="text-center p-6">
                <h3 class="font-bold text-gray-900 mb-2">Innovation</h3>
                <p class="text-gray-600 text-sm">Continuously evolving to meet the changing needs of education.</p>
            </div>
            <div class="text-center p-6">
                <h3 class="font-bold text-gray-900 mb-2">Reliability</h3>
                <p class="text-gray-600 text-sm">Dependable performance that schools can count on every day.</p>
            </div>
        </div>
    </div>
</section>
@endsection

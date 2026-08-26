@extends('layouts.website')

@section('title', 'EduSphere - Cloud-Based School Management Platform')

@section('content')
{{-- Hero Section --}}
<section class="relative bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-900 overflow-hidden">
    <div class="absolute inset-0 bg-grid-white/5 bg-grid-pattern"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-32 relative z-10">
        <div class="lg:flex lg:items-center lg:gap-12">
            <div class="lg:w-1/2 text-center lg:text-left">
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-white leading-tight">
                    Manage Your Entire School from One Powerful Platform
                </h1>
                <p class="mt-6 text-lg sm:text-xl text-blue-100 leading-relaxed max-w-2xl">
                    EduSphere simplifies administration, academics, finance, communication, and reporting within a single cloud-based solution. Empowering schools to operate efficiently and focus on what matters most — education.
                </p>
                <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="{{ route('register') }}" class="bg-white text-blue-700 px-8 py-3 rounded-lg font-semibold text-lg hover:bg-blue-50 transition shadow-lg">
                        Register Your School
                    </a>
                    <a href="{{ route('features') }}" class="bg-transparent border-2 border-white text-white px-8 py-3 rounded-lg font-semibold text-lg hover:bg-white hover:text-blue-700 transition">
                        Explore Features
                    </a>
                </div>
                <p class="mt-4 text-blue-200 text-sm">No installation needed. Free trial available.</p>
            </div>
            <div class="hidden lg:block lg:w-1/2">
                <div class="relative">
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 border border-white/20">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-white/10 rounded-xl p-4">
                                <div class="w-8 h-8 bg-green-400 rounded-lg mb-2"></div>
                                <div class="h-3 bg-white/20 rounded w-3/4 mb-2"></div>
                                <div class="h-2 bg-white/10 rounded w-1/2"></div>
                            </div>
                            <div class="bg-white/10 rounded-xl p-4">
                                <div class="w-8 h-8 bg-blue-400 rounded-lg mb-2"></div>
                                <div class="h-3 bg-white/20 rounded w-3/4 mb-2"></div>
                                <div class="h-2 bg-white/10 rounded w-1/2"></div>
                            </div>
                            <div class="bg-white/10 rounded-xl p-4">
                                <div class="w-8 h-8 bg-purple-400 rounded-lg mb-2"></div>
                                <div class="h-3 bg-white/20 rounded w-3/4 mb-2"></div>
                                <div class="h-2 bg-white/10 rounded w-1/2"></div>
                            </div>
                            <div class="bg-white/10 rounded-xl p-4">
                                <div class="w-8 h-8 bg-orange-400 rounded-lg mb-2"></div>
                                <div class="h-3 bg-white/20 rounded w-3/4 mb-2"></div>
                                <div class="h-2 bg-white/10 rounded w-1/2"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="absolute bottom-0 left-0 right-0 h-16 bg-gradient-to-t from-white to-transparent"></div>
</section>

{{-- Key Benefits Section --}}
<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-900">Why Schools Choose EduSphere</h2>
            <p class="mt-4 text-lg text-gray-600">A comprehensive platform designed to transform the way educational institutions operate.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path></svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Cloud-Based Access</h3>
                <p class="text-gray-600 text-sm leading-relaxed">Access your school from anywhere, anytime, on any device with an internet connection. No software installation required.</p>
            </div>
            <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Multi-School Architecture</h3>
                <p class="text-gray-600 text-sm leading-relaxed">Manage multiple institutions from a single platform with complete data isolation between each school.</p>
            </div>
            <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Secure Data Management</h3>
                <p class="text-gray-600 text-sm leading-relaxed">Enterprise-grade security with encrypted communication, role-based access control, and strict tenant isolation.</p>
            </div>
            <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Automated Report Cards</h3>
                <p class="text-gray-600 text-sm leading-relaxed">Generate professional, customisable report cards automatically with accurate calculations, grades, and rankings.</p>
            </div>
            <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Student Lifecycle Management</h3>
                <p class="text-gray-600 text-sm leading-relaxed">Track students from admission through graduation with comprehensive profiles, academic records, and progress monitoring.</p>
            </div>
            <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 bg-teal-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Academic Analytics</h3>
                <p class="text-gray-600 text-sm leading-relaxed">Make data-driven decisions with comprehensive dashboards, performance reports, and institutional statistics.</p>
            </div>
        </div>
    </div>
</section>

{{-- Platform Overview --}}
<section class="py-16 lg:py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-900">Everything You Need to Run Your School</h2>
            <p class="mt-4 text-lg text-gray-600">A complete suite of integrated modules covering every aspect of school management.</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
            <div class="bg-white rounded-xl p-5 text-center border border-gray-100 hover:shadow-md transition">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <span class="text-sm font-medium text-gray-900">Students</span>
            </div>
            <div class="bg-white rounded-xl p-5 text-center border border-gray-100 hover:shadow-md transition">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21v-2a4 4 0 00-4-4H9a4 4 0 00-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                </div>
                <span class="text-sm font-medium text-gray-900">Teachers</span>
            </div>
            <div class="bg-white rounded-xl p-5 text-center border border-gray-100 hover:shadow-md transition">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <span class="text-sm font-medium text-gray-900">Attendance</span>
            </div>
            <div class="bg-white rounded-xl p-5 text-center border border-gray-100 hover:shadow-md transition">
                <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                    <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <span class="text-sm font-medium text-gray-900">Timetable</span>
            </div>
            <div class="bg-white rounded-xl p-5 text-center border border-gray-100 hover:shadow-md transition">
                <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <span class="text-sm font-medium text-gray-900">Finance</span>
            </div>
            <div class="bg-white rounded-xl p-5 text-center border border-gray-100 hover:shadow-md transition">
                <div class="w-10 h-10 bg-teal-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                    <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                </div>
                <span class="text-sm font-medium text-gray-900">Report Cards</span>
            </div>
            <div class="bg-white rounded-xl p-5 text-center border border-gray-100 hover:shadow-md transition">
                <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <span class="text-sm font-medium text-gray-900">Exams</span>
            </div>
            <div class="bg-white rounded-xl p-5 text-center border border-gray-100 hover:shadow-md transition">
                <div class="w-10 h-10 bg-pink-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                    <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                </div>
                <span class="text-sm font-medium text-gray-900">Notifications</span>
            </div>
            <div class="bg-white rounded-xl p-5 text-center border border-gray-100 hover:shadow-md transition">
                <div class="w-10 h-10 bg-cyan-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                    <svg class="w-5 h-5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path></svg>
                </div>
                <span class="text-sm font-medium text-gray-900">Analytics</span>
            </div>
            <div class="bg-white rounded-xl p-5 text-center border border-gray-100 hover:shadow-md transition">
                <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
                <span class="text-sm font-medium text-gray-900">Configuration</span>
            </div>
        </div>
    </div>
</section>

{{-- Statistics Section --}}
<section class="py-16 lg:py-20 bg-blue-600">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 text-center">
            <div>
                <p class="text-4xl sm:text-5xl font-bold text-white">500+</p>
                <p class="mt-2 text-blue-200">Registered Schools</p>
            </div>
            <div>
                <p class="text-4xl sm:text-5xl font-bold text-white">50K+</p>
                <p class="mt-2 text-blue-200">Active Students</p>
            </div>
            <div>
                <p class="text-4xl sm:text-5xl font-bold text-white">5K+</p>
                <p class="mt-2 text-blue-200">Teachers</p>
            </div>
            <div>
                <p class="text-4xl sm:text-5xl font-bold text-white">99.9%</p>
                <p class="mt-2 text-blue-200">System Uptime</p>
            </div>
        </div>
    </div>
</section>

{{-- Testimonials --}}
<section class="py-16 lg:py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-900">Trusted by Schools</h2>
            <p class="mt-4 text-lg text-gray-600">Hear from administrators and educators who use EduSphere daily.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm">
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold">M</div>
                    <div class="ml-3">
                        <p class="font-semibold text-gray-900">Marie N. Ngassa</p>
                        <p class="text-sm text-gray-500">Principal, Bright Future Academy</p>
                    </div>
                </div>
                <p class="text-gray-600 text-sm leading-relaxed">"EduSphere has transformed how we manage our school. Report cards that used to take weeks are now generated in minutes. The parent portal has greatly improved communication with families."</p>
            </div>
            <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm">
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center text-white font-bold">J</div>
                    <div class="ml-3">
                        <p class="font-semibold text-gray-900">John T. Mbah</p>
                        <p class="text-sm text-gray-500">ICT Director, Excellence College</p>
                    </div>
                </div>
                <p class="text-gray-600 text-sm leading-relaxed">"The multi-tenant architecture is exactly what we needed for our group of schools. Each campus operates independently, yet we have central oversight. Exceptional platform."</p>
            </div>
            <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm">
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 bg-purple-600 rounded-full flex items-center justify-center text-white font-bold">S</div>
                    <div class="ml-3">
                        <p class="font-semibold text-gray-900">Sarah K. Fon</p>
                        <p class="text-sm text-gray-500">Bursar, Unity Secondary School</p>
                    </div>
                </div>
                <p class="text-gray-600 text-sm leading-relaxed">"Fee management has never been easier. Tracking payments, generating receipts, and monitoring outstanding balances is now completely automated. A game-changer for our finance department."</p>
            </div>
        </div>
    </div>
</section>

{{-- CTA Section --}}
<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl sm:text-4xl font-bold text-gray-900">Ready to Transform Your School?</h2>
        <p class="mt-4 text-lg text-gray-600 max-w-2xl mx-auto">Join hundreds of schools already using EduSphere to simplify administration, improve communication, and enhance educational outcomes.</p>
        <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('register') }}" class="bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold text-lg hover:bg-blue-700 transition shadow-lg">Register Your School</a>
        </div>
    </div>
</section>
@endsection

@extends('layouts.website')

@section('title', 'Features - EduSphere')

@section('content')
<section class="bg-gradient-to-br from-blue-600 to-indigo-800 py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl sm:text-5xl font-bold text-white">Powerful Features for Modern Schools</h1>
        <p class="mt-4 text-xl text-blue-100 max-w-3xl mx-auto">Everything you need to manage your educational institution efficiently, all in one platform.</p>
    </div>
</section>

<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-20">
        @php
            $features = [
                ['title' => 'Student Management', 'desc' => 'Comprehensive student lifecycle management from admission to graduation. Maintain detailed profiles including academic records, medical information, guardian details, and document management. Support for promotions, transfers, suspensions, and alumni tracking.', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 'color' => 'blue'],
                ['title' => 'Teacher Management', 'desc' => 'Maintain comprehensive teacher records including qualifications, employment history, subject specialisations, and class assignments. Track attendance, workload distribution, and professional development activities.', 'icon' => 'M19 21v-2a4 4 0 00-4-4H9a4 4 0 00-4 4v2', 'color' => 'green'],
                ['title' => 'Parent Portal', 'desc' => 'Empower parents with secure access to their children academic performance, attendance records, fee balances, and school announcements. Strengthen the home-school connection through transparent communication.', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857', 'color' => 'purple'],
                ['title' => 'Attendance Management', 'desc' => 'Record and monitor daily attendance for students and staff. Generate automated attendance reports, identify absenteeism patterns, and maintain historical records for analysis and reporting.', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'orange'],
                ['title' => 'Timetable Management', 'desc' => 'Create and manage class and teacher timetables with intelligent conflict detection. Allocate subjects, teachers, classrooms, and lesson periods efficiently while avoiding scheduling conflicts.', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'color' => 'red'],
                ['title' => 'Examinations & Results', 'desc' => 'Manage the complete examination lifecycle: define assessments, enter marks, calculate totals and averages, assign grades, determine rankings, and publish results. Automated calculations eliminate manual errors.', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'color' => 'indigo'],
                ['title' => 'Report Cards', 'desc' => 'Generate professional, customisable report cards with your school branding. Configure grading scales, subject arrangements, signatures, comments, and ranking display. Automatic calculations ensure accuracy.', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4', 'color' => 'teal'],
                ['title' => 'Finance Management', 'desc' => 'Define fee structures, record payments, generate receipts, and track outstanding balances. Support for multiple fee categories, discounts, scholarships, and comprehensive financial reporting.', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'pink'],
                ['title' => 'Notifications & Communication', 'desc' => 'Keep everyone informed with integrated announcements and notifications. Send examination schedules, fee reminders, attendance alerts, and school events to selected users or groups.', 'icon' => 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9', 'color' => 'yellow'],
                ['title' => 'Analytics & Reports', 'desc' => 'Make data-driven decisions with comprehensive dashboards and analytics. Monitor academic performance, attendance trends, financial summaries, and institutional statistics in real time.', 'icon' => 'M11 3.055A9.001 9.001 0 1020.945 13H11V3.055zM20.488 9H15V3.512A9.025 9.025 0 0120.488 9z', 'color' => 'cyan'],
                ['title' => 'School Configuration', 'desc' => 'Customise every aspect of your school environment. Configure academic calendars, grading systems, report card layouts, fee structures, user roles, permissions, and branding to match your requirements.', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z', 'color' => 'gray']
            ];

            $colorClasses = [
                'blue' => 'bg-blue-50 text-blue-600',
                'green' => 'bg-green-50 text-green-600',
                'purple' => 'bg-purple-50 text-purple-600',
                'orange' => 'bg-orange-50 text-orange-600',
                'red' => 'bg-red-50 text-red-600',
                'indigo' => 'bg-indigo-50 text-indigo-600',
                'teal' => 'bg-teal-50 text-teal-600',
                'pink' => 'bg-pink-50 text-pink-600',
                'yellow' => 'bg-yellow-50 text-yellow-600',
                'cyan' => 'bg-cyan-50 text-cyan-600',
                'gray' => 'bg-gray-50 text-gray-600',
            ];
        @endphp

        @foreach ($features as $i => $feature)
            <div class="flex flex-col {{ $i % 2 === 0 ? 'lg:flex-row' : 'lg:flex-row-reverse' }} gap-8 lg:gap-16 items-center">
                <div class="lg:w-1/2">
                    <div class="w-14 h-14 {{ $colorClasses[$feature['color']] }} rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $feature['icon'] }}"></path></svg>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4">{{ $feature['title'] }}</h2>
                    <p class="text-gray-600 leading-relaxed">{{ $feature['desc'] }}</p>
                </div>
                <div class="lg:w-1/2">
                    <div class="bg-gray-50 rounded-2xl p-8 border border-gray-100">
                        <div class="h-48 flex items-center justify-center text-gray-300">
                            <svg class="w-32 h-32" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="{{ $feature['icon'] }}"></path></svg>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

<section class="py-16 lg:py-20 bg-blue-600">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl sm:text-4xl font-bold text-white">Ready to Get Started?</h2>
        <p class="mt-4 text-lg text-blue-100">Join hundreds of schools already using EduSphere.</p>
        <div class="mt-8">
            <a href="{{ route('register') }}" class="inline-block bg-white text-blue-700 px-8 py-3 rounded-lg font-semibold text-lg hover:bg-blue-50 transition shadow-lg">Register Your School</a>
        </div>
    </div>
</section>
@endsection

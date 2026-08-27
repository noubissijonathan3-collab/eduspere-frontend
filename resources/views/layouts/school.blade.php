<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>window.EDUSPHERE_API = "{{ config('eduspere.api_url') }}";</script>
    <script>window.fetch = (function(orig) { return function(input, init) { init = init || {}; init.headers = Object.assign({}, init.headers, { 'ngrok-skip-browser-warning': 'true' }); return orig.call(window, input, init); }; })(window.fetch);</script>
    <title>@yield('title', 'School Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .sidebar-link { display: flex; align-items: center; gap: 0.75rem; padding: 0.6rem 0.9rem; border-radius: 0.5rem; color: #6b7280; font-size: 0.875rem; font-weight: 500; transition: all 0.15s; }
        .sidebar-link:hover { background: #f0fdf4; color: #16a34a; }
        .sidebar-link.active { background: #f0fdf4; color: #16a34a; font-weight: 600; }
        .sidebar-link.locked { color: #d1d5db; cursor: not-allowed; }
        .sidebar-link.locked:hover { background: transparent; color: #d1d5db; }
        #school-brand { display: flex; align-items: center; gap: 0.5rem; min-width: 0; }
        #school-brand-avatar { width: 2rem; height: 2rem; border-radius: 0.5rem; background: #16a34a; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0; overflow: hidden; }
        #school-brand-avatar img { width: 100%; height: 100%; object-fit: contain; }
        .topnav-link { display: flex; align-items: center; gap: 0.4rem; padding: 0.5rem 0.75rem; border-radius: 0.5rem; color: #4b5563; font-size: 0.875rem; font-weight: 500; transition: all 0.15s; }
        .topnav-link:hover { background: #f3f4f6; color: #111827; }
    </style>
</head>
<body class="font-sans antialiased text-gray-900 bg-gray-50">
    <div x-data="schoolShell()" x-init="init()" class="h-screen flex flex-col overflow-hidden">
        {{-- ─── Top Navigation Bar ─── --}}
        <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-4 lg:px-6 flex-shrink-0">
            <div class="flex items-center gap-3 min-w-0">
                <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100 -ml-1" title="Toggle menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <a href="{{ route('school.dashboard') }}" class="flex items-center gap-2 min-w-0">
                    <span id="school-brand">
                        <span id="school-brand-avatar">S</span>
                        <span id="school-brand-name" class="font-bold text-gray-900 truncate">School</span>
                    </span>
                </a>
                <span id="academic-year-badge" class="hidden sm:inline-flex items-center text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full font-medium">Academic Year: Not Set</span>
            </div>
            <div class="flex items-center gap-1">
                <div class="hidden md:block relative mr-2">
                    <input type="text" placeholder="Global search..." class="w-56 pl-9 pr-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                    <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <button class="topnav-link" title="Notifications">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    <span class="hidden xl:inline">Notifications</span>
                </button>
                <a href="#" class="topnav-link hidden lg:flex">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    Messages
                </a>
                <span class="hidden md:inline-flex items-center gap-2 ml-1 pl-3 border-l border-gray-200">
                    <span id="profile-avatar" class="w-8 h-8 bg-green-600 rounded-full flex items-center justify-center text-white text-sm font-bold">A</span>
                    <span class="text-left leading-tight">
                        <span id="profile-name" class="block text-sm font-semibold text-gray-900">Administrator</span>
                        <span class="block text-xs text-gray-400">School Admin</span>
                    </span>
                </span>
                <a href="#" class="topnav-link" title="Settings">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </a>
                <a href="#" @click.prevent="logout" class="topnav-link" title="Logout">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                </a>
            </div>
        </header>

        <div class="flex flex-1 overflow-hidden">
            {{-- Mobile backdrop --}}
            <div x-show="sidebarOpen" x-transition.opacity.duration.200 class="fixed inset-0 bg-black/40 z-30 lg:hidden" @click="sidebarOpen = false" style="display:none;"></div>

            {{-- ─── Left Sidebar ─── --}}
            <aside @click="sidebarOpen = false" class="w-64 bg-white border-r border-gray-200 flex flex-col flex-shrink-0 overflow-hidden fixed inset-y-0 left-0 z-40 transform transition-transform duration-300 -translate-x-full lg:static lg:translate-x-0" :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
                <nav class="flex-1 overflow-y-auto p-3 space-y-0.5">
                    <a href="{{ route('school.dashboard') }}" class="sidebar-link {{ request()->routeIs('school.dashboard') ? 'active' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        Dashboard
                    </a>

                    <p class="px-3 pt-4 pb-1 text-xs font-semibold text-gray-400 uppercase tracking-wide">School</p>
                    <a href="{{ route('school.configuration') }}" class="sidebar-link {{ request()->routeIs('school.configuration') ? 'active' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        School Configuration
                    </a>

                    <p class="px-3 pt-4 pb-1 text-xs font-semibold text-gray-400 uppercase tracking-wide">People</p>
                    <a href="#" class="sidebar-link" :class="!can('students') && 'locked'" @click="require('students', $event)">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/></svg>
                        Students
                        <svg x-show="!can('students')" class="w-4 h-4 ml-auto text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
                    </a>
                    <a href="{{ route('school.teachers') }}" class="sidebar-link {{ request()->routeIs('school.teachers') ? 'active' : '' }}" :class="!can('teachers') && 'locked'" @click="require('teachers', $event)">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span x-text="teacherLabel">Teachers</span>
                        <svg x-show="!can('teachers')" class="w-4 h-4 ml-auto text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
                    </a>
                    <a href="#" class="sidebar-link" :class="!can('parents') && 'locked'" @click="require('parents', $event)">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/></svg>
                        Parents
                        <svg x-show="!can('parents')" class="w-4 h-4 ml-auto text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
                    </a>

                    <p class="px-3 pt-4 pb-1 text-xs font-semibold text-gray-400 uppercase tracking-wide">Academics</p>
                    <a x-show="usesDepartments" href="{{ route('school.departments') }}" class="sidebar-link" :class="!can('departments') && 'locked'" @click="require('departments', $event)">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        Department Management
                        <svg x-show="!can('departments')" class="w-4 h-4 ml-auto text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
                    </a>
                    <a href="{{ route('school.classes') }}" class="sidebar-link {{ request()->routeIs('school.classes') ? 'active' : '' }}" :class="!can('classes') && 'locked'" @click="require('classes', $event)">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        <span x-text="classLabel + ' Management'">Class Management</span>
                        <svg x-show="!can('classes')" class="w-4 h-4 ml-auto text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
                    </a>
                    <a href="{{ route('school.subjects') }}" class="sidebar-link {{ request()->routeIs('school.subjects') ? 'active' : '' }}" :class="!can('subjects') && 'locked'" @click="require('subjects', $event)">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        Subject Management
                        <svg x-show="!can('subjects')" class="w-4 h-4 ml-auto text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
                    </a>
                    <a href="#" class="sidebar-link" :class="!can('attendance') && 'locked'" @click="require('attendance', $event)">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Attendance
                        <svg x-show="!can('attendance')" class="w-4 h-4 ml-auto text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
                    </a>
                    <a href="#" class="sidebar-link" :class="!can('timetable') && 'locked'" @click="require('timetable', $event)">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                        Timetable
                        <svg x-show="!can('timetable')" class="w-4 h-4 ml-auto text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
                    </a>
                    <a href="#" class="sidebar-link" :class="!can('exams') && 'locked'" @click="require('exams', $event)">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                        <span x-text="examLabel">Examinations</span>
                        <svg x-show="!can('exams')" class="w-4 h-4 ml-auto text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
                    </a>
                    <a href="#" class="sidebar-link" :class="!can('results') && 'locked'" @click="require('results', $event)">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Results
                        <svg x-show="!can('results')" class="w-4 h-4 ml-auto text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
                    </a>
                    <a href="{{ route('school.reportCards') }}" class="sidebar-link {{ request()->routeIs('school.reportCards') ? 'active' : '' }}" :class="!can('reportcards') && 'locked'" @click="require('reportcards', $event)">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span x-text="reportCardLabel">Report Cards</span>
                        <svg x-show="!can('reportcards')" class="w-4 h-4 ml-auto text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
                    </a>

                    <p class="px-3 pt-4 pb-1 text-xs font-semibold text-gray-400 uppercase tracking-wide">Operations</p>
                    <a href="#" class="sidebar-link" :class="!can('finance') && 'locked'" @click="require('finance', $event)">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Finance
                        <svg x-show="!can('finance')" class="w-4 h-4 ml-auto text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
                    </a>
                    <a href="#" class="sidebar-link" :class="!can('communication') && 'locked'" @click="require('communication', $event)">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                        Communication
                        <svg x-show="!can('communication')" class="w-4 h-4 ml-auto text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
                    </a>
                    <a href="#" class="sidebar-link" :class="!can('reports') && 'locked'" @click="require('reports', $event)">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Reports
                        <svg x-show="!can('reports')" class="w-4 h-4 ml-auto text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
                    </a>
                    <a href="#" class="sidebar-link" :class="!can('documents') && 'locked'" @click="require('documents', $event)">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        Documents
                        <svg x-show="!can('documents')" class="w-4 h-4 ml-auto text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
                    </a>

                    <p class="px-3 pt-4 pb-1 text-xs font-semibold text-gray-400 uppercase tracking-wide">General</p>
                    <a href="#" class="sidebar-link" @click="settingsPlaceholder($event)">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Settings
                    </a>
                </nav>

                {{-- ─── Configuration Progress Widget ─── --}}
                <div class="p-4 border-t border-gray-200">
                    <div class="bg-green-50 rounded-xl p-4">
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-sm font-semibold text-gray-900">School Configuration</p>
                            <p class="text-sm font-bold text-green-700" x-text="progress + '%'"></p>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2 mb-3">
                            <div class="bg-green-600 h-2 rounded-full transition-all duration-500" :style="`width: ${progress}%`"></div>
                        </div>
                        <p class="text-xs text-gray-500 mb-3" x-text="statusText"></p>
                        <template x-if="!setupCompleted">
                            <a href="{{ route('school.configuration') }}" class="block text-center bg-green-600 text-white text-xs font-semibold py-2 rounded-lg hover:bg-green-700 transition">Continue Configuration</a>
                        </template>
                    </div>
                </div>
            </aside>

            {{-- ─── Main Content ─── --}}
            <main class="flex-1 overflow-y-auto">
                <div class="p-6 lg:p-8">
                    @yield('content')
                </div>
            </main>
        </div>

        {{-- Module lock notice toast --}}
        <div x-show="lockNotice" x-transition.opacity.duration.300ms class="fixed bottom-4 right-4 bg-gray-900 text-white px-4 py-3 rounded-lg text-sm shadow-lg max-w-sm" style="display:none;">
            <span x-text="lockNotice"></span>
        </div>
    </div>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
    function schoolShell() {
        return {
            progress: 0,
            setupCompleted: false,
            itemStatus: {},
            lockNotice: '',
            lockTimer: null,
            sidebarOpen: false,
            usesDepartments: true,
            classLabel: 'Class',
            teacherLabel: 'Teachers',
            examLabel: 'Examinations',
            reportCardLabel: 'Report Cards',
            async init() {
                this.applyBrand();
                await this.fetchProgress();
            },
            applyBrand() {
                try {
                    var school = JSON.parse(localStorage.getItem('edusphere_school') || '{}');
                    var user = JSON.parse(localStorage.getItem('edusphere_user') || '{}');
                    var setup = JSON.parse(localStorage.getItem('edusphere_setup') || '{}');
                    var avatar = document.getElementById('school-brand-avatar');
                    var apiHost = window.EDUSPHERE_API;
                    var logo = setup.schoolProfile && setup.schoolProfile.logo;
                    if (school.name) {
                        document.getElementById('school-brand-name').textContent = school.name;
                    }
                    if (logo) {
                        var img = document.createElement('img');
                        img.src = logo.startsWith('http') ? logo : apiHost + logo;
                        img.alt = school.name || 'School logo';
                        avatar.textContent = '';
                        avatar.appendChild(img);
                    } else {
                        avatar.textContent = school.name ? school.name.charAt(0).toUpperCase() : 'S';
                    }
                    if (school.setupCompleted) this.setupCompleted = true;
                    if (user.name) {
                        document.getElementById('profile-name').textContent = user.name;
                        document.getElementById('profile-avatar').textContent = user.name.charAt(0).toUpperCase();
                    }
                } catch (e) {}
            },
            async fetchProgress() {
                var token = localStorage.getItem('edusphere_token');
                if (!token) return;
                var API = window.EDUSPHERE_API + '/api/v1/school/setup';
                try {
                    var resp = await fetch(API, { headers: { 'Authorization': 'Bearer ' + token } });
                    if (resp.ok) {
                        var result = await resp.json();
                        var data = result.data;
                        if (data) {
                            this.progress = data.progress || 0;
                            this.setupCompleted = data.completed;
                            (data.items || []).forEach(function (it) { this.itemStatus[it.key] = it.status; }, this);
                            if (data.profile) {
                                this.usesDepartments = data.profile.usesDepartments !== false;
                                this.classLabel = data.profile.classLabel || 'Class';
                                this.teacherLabel = data.profile.teacherLabel || 'Teachers';
                                this.examLabel = data.profile.label === 'University' ? 'Assessment' : (data.profile.label === 'Nursery' ? 'Assessments' : 'Examinations');
                                this.reportCardLabel = data.profile.label === 'University' ? 'Transcript' : 'Report Cards';
                            }
                        }
                        this.updateBadges();
                    }
                } catch (e) {}
            },
            updateBadges() {
                try {
                    var school = JSON.parse(localStorage.getItem('edusphere_school') || '{}');
                    var yearEl = document.getElementById('academic-year-badge');
                    var setup = JSON.parse(localStorage.getItem('edusphere_setup') || '{}');
                    var year = setup.academicCalendar && setup.academicCalendar.academicYear;
                    if (year) {
                        yearEl.textContent = 'Academic Year: ' + year;
                    }
                } catch (e) {}
            },
            can(module) {
                if (module === 'departments') return true;
                if (module === 'classes') return true;
                if (module === 'subjects') return true;
                return this.setupCompleted;
            },
            require(module, ev) {
                if (!this.can(module)) {
                    ev.preventDefault();
                    this.showLock('This module unlocks once your school configuration is complete.');
                }
            },
            settingsPlaceholder(ev) {
                ev.preventDefault();
                this.showLock('School settings are not configured yet.');
            },
            showLock(msg) {
                this.lockNotice = msg;
                clearTimeout(this.lockTimer);
                this.lockTimer = setTimeout(() => { this.lockNotice = ''; }, 3000);
            },
            logout() {
                localStorage.removeItem('edusphere_token');
                localStorage.removeItem('edusphere_refresh');
                localStorage.removeItem('edusphere_user');
                localStorage.removeItem('edusphere_school');
                localStorage.removeItem('edusphere_setup');
                window.location.href = '/';
            },
            get statusText() {
                if (this.setupCompleted) return 'School is fully configured and operational.';
                if (this.progress === 0) return 'Configuration not started.';
                return 'Complete the remaining items to activate your school.';
            },
        };
    }
    </script>
    @stack('scripts')
</body>
</html>

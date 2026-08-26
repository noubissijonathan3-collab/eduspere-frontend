@extends('layouts.school')

@section('title', 'School Dashboard')

@section('content')
<div x-data="dashboardApp()" x-init="init()" class="max-w-7xl mx-auto">
    {{-- ─── Welcome / Status Banner ─── --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-6 lg:p-8 mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    Welcome, <span class="text-green-700" x-text="adminName || 'Administrator'"></span>
                </h1>
                <p class="text-gray-500 mt-1" x-text="school.name ? school.name + ' — School Management Dashboard' : 'School Management Dashboard'"></p>
                <div class="flex flex-wrap gap-2 mt-4 text-xs font-medium">
                    <span class="px-3 py-1 rounded-full" :class="setupCompleted ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700'"
                          x-text="setupCompleted ? 'Status: Operational' : 'Status: Setup In Progress'"></span>
                    <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700" x-text="'Academic Year: ' + (academicYear || 'Not Configured')"></span>
                </div>
            </div>
            <div class="flex-shrink-0">
                <div class="text-center lg:text-right">
                    <p class="text-4xl font-bold text-green-700" x-text="progress + '%'"></p>
                    <p class="text-sm text-gray-500">Configuration Progress</p>
                    <div class="w-48 lg:w-56 h-2 bg-gray-200 rounded-full mt-2 ml-auto">
                        <div class="bg-green-600 h-2 rounded-full transition-all duration-500" :style="`width: ${progress}%`"></div>
                    </div>
                </div>
            </div>
        </div>

        <template x-if="!setupCompleted">
            <div class="mt-6 border-t border-gray-100 pt-6">
                <p class="text-gray-600 text-sm">
                    Before your school can begin <strong>daily operations</strong>, please complete the required school configuration.
                </p>
                <a href="{{ route('school.configuration') }}" class="inline-block mt-4 bg-green-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-700 transition shadow-lg">Start Configuration</a>
            </div>
        </template>
        <template x-if="setupCompleted">
            <div class="mt-6 border-t border-gray-100 pt-6 bg-green-50 rounded-xl p-4">
                <p class="text-green-800 text-sm font-medium">
                    Your school is fully configured and operational. All management modules are now available.
                </p>
            </div>
        </template>
    </div>

    {{-- ─── Stats Overview ─── --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <p class="text-sm text-gray-500">Classes</p>
            <p class="text-2xl font-bold text-gray-900 mt-1" x-text="stats.classes"></p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <p class="text-sm text-gray-500">Subjects</p>
            <p class="text-2xl font-bold text-gray-900 mt-1" x-text="stats.subjects"></p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <p class="text-sm text-gray-500">Departments</p>
            <p class="text-2xl font-bold text-gray-900 mt-1" x-text="stats.departments"></p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <p class="text-sm text-gray-500">Fee Categories</p>
            <p class="text-2xl font-bold text-gray-900 mt-1" x-text="stats.fees"></p>
        </div>
    </div>

    {{-- ─── School Configuration Section ─── --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-6 lg:p-8 mb-6">
        <div class="flex items-center justify-between mb-1">
            <h2 class="text-xl font-bold text-gray-900">School Configuration</h2>
            <span class="text-sm text-gray-400" x-text="completedCount + ' of ' + configItems.length + ' completed'"></span>
        </div>
        <p class="text-sm text-gray-500 mb-6">Each item opens a dedicated configuration page. Modules become available once their prerequisites are configured.</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <template x-for="item in configItems" :key="item.key">
                <div class="border rounded-xl p-4 flex items-center justify-between gap-4" :class="item.status === 'completed' ? 'border-green-200 bg-green-50' : 'border-gray-200 bg-white'">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-9 h-9 rounded-full flex items-center justify-center flex-shrink-0"
                              :class="item.status === 'completed' ? 'bg-green-600 text-white' : 'bg-gray-100 text-gray-500'">
                            <template x-if="item.status === 'completed'">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </template>
                            <template x-if="item.status !== 'completed'">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </template>
                        </span>
                        <div class="min-w-0">
                            <p class="font-semibold text-gray-900 truncate" x-text="item.label"></p>
                            <p class="text-xs font-medium" :class="item.status === 'completed' ? 'text-green-600' : 'text-amber-600'" x-text="item.status === 'completed' ? 'Completed' : 'Pending'"></p>
                        </div>
                    </div>
                    <a :href="'{{ route('school.configuration') }}/' + item.key"
                       class="flex-shrink-0 px-4 py-2 rounded-lg text-sm font-semibold transition"
                       :class="item.status === 'completed' ? 'border border-green-300 text-green-700 hover:bg-green-100' : 'bg-green-600 text-white hover:bg-green-700'">
                        <span x-text="item.status === 'completed' ? 'Edit' : 'Configure'"></span>
                    </a>
                </div>
            </template>
        </div>
    </div>
</div>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
function dashboardApp() {
    const API = window.EDUSPHERE_API + '/api/v1/school/setup';

    return {
        school: JSON.parse(localStorage.getItem('edusphere_school') || '{}'),
        adminName: (JSON.parse(localStorage.getItem('edusphere_user') || '{}') || {}).name || '',
        configItems: [],
        progress: 0,
        setupCompleted: false,
        academicYear: '',
        stats: { classes: '—', subjects: '—', departments: '—', fees: '—' },

        get completedCount() {
            return this.configItems.filter(i => i.status === 'completed').length;
        },

        async init() {
            var token = localStorage.getItem('edusphere_token');
            if (!token) { window.location.href = '/login'; return; }
            try {
                var resp = await fetch(API, { headers: { 'Authorization': 'Bearer ' + token } });
                if (resp.ok) {
                    var result = await resp.json();
                    var data = result.data;
                    if (data) {
                        this.configItems = data.items || [];
                        this.progress = data.progress || 0;
                        this.setupCompleted = data.completed;
                        var d = data.data || {};
                        this.academicYear = (d.academicCalendar && d.academicCalendar.academicYear) || '';
                        this.stats = {
                            classes: (d.classes || []).length || '—',
                            subjects: (d.subjects || []).length || '—',
                            departments: (d.departments || []).length || '—',
                            fees: (d.feeCategories || []).length || '—',
                        };
                        localStorage.setItem('edusphere_setup', JSON.stringify(data.data || {}));
                        var s = JSON.parse(localStorage.getItem('edusphere_school') || '{}');
                        s.setupCompleted = data.completed;
                        s.setupProgress = data.progress;
                        localStorage.setItem('edusphere_school', JSON.stringify(s));
                        this.$nextTick(() => window.dispatchEvent(new CustomEvent('school-progress-updated', { detail: { progress: data.progress, completed: data.completed } })));
                    }
                }
            } catch (e) {
                console.warn('Could not load school configuration', e);
            }
        },
    };
}
</script>
@endsection

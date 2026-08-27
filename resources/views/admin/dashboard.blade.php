@extends('layouts.admin')

@section('title', 'Dashboard - EduSphere Admin')

@section('content')
<div x-data="dashboardApp()" x-init="init()">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
        <button @click="refresh" class="text-sm text-blue-600 hover:underline flex items-center gap-1" x-text="loading ? 'Loading...' : 'Refresh'"></button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <p class="text-sm font-medium text-gray-500">Pending Review</p>
            <p class="text-3xl font-bold text-gray-900 mt-1" x-text="stats.pendingReview || 0"></p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <p class="text-sm font-medium text-gray-500">Under Review</p>
            <p class="text-3xl font-bold text-blue-600 mt-1" x-text="stats.under_review || 0"></p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <p class="text-sm font-medium text-gray-500">Approved</p>
            <p class="text-3xl font-bold text-green-600 mt-1" x-text="stats.approved || 0"></p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <p class="text-sm font-medium text-gray-500">Registered Today</p>
            <p class="text-3xl font-bold text-purple-600 mt-1" x-text="stats.registeredToday || 0"></p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h2 class="text-sm font-semibold text-gray-700 mb-3">Status Breakdown</h2>
            <div class="space-y-2">
                <template x-for="(count, status) in statusLabels" :key="status">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-600" x-text="statusLabels[status]"></span>
                        <span class="font-semibold" x-text="stats[status] || 0"></span>
                    </div>
                </template>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h2 class="text-sm font-semibold text-gray-700 mb-3">Plan Distribution</h2>
            <div class="space-y-2">
                <template x-for="(count, plan) in planLabels" :key="plan">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-600" x-text="planLabels[plan]"></span>
                        <span class="font-semibold" x-text="planDistribution[plan] || 0"></span>
                    </div>
                </template>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h2 class="text-sm font-semibold text-gray-700 mb-3">Quick Actions</h2>
            <div class="space-y-2">
                <a href="{{ route('admin.applications') }}" class="block w-full text-center bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-700 transition">View Application Queue</a>
                <a href="{{ route('admin.applications') }}?status=email_verified" class="block w-full text-center bg-yellow-500 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-yellow-600 transition">Review Pending Applications</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function dashboardApp() {
    const API = window.EDUSPHERE_API + '/api/v1/review';

    return {
        loading: true,
        stats: {},
        planDistribution: {},
        statusLabels: {
            email_verified: 'Email Verified',
            under_review: 'Under Review',
            awaiting_applicant: 'Awaiting Response',
            approved: 'Approved',
            rejected: 'Rejected',
            suspended: 'Suspended',
            pending_email_verification: 'Pending Verification',
            draft: 'Draft',
        },
        planLabels: {
            free: 'Free Trial',
            basic: 'Basic',
            standard: 'Standard',
            premium: 'Premium',
            enterprise: 'Enterprise',
        },
        async init() {
            await this.loadStats();
        },
        async loadStats() {
            this.loading = true;
            try {
                const resp = await fetch(`${API}/stats`);
                if (resp.ok) {
                    const data = await resp.json();
                    this.stats = data.data.counts || {};
                    this.planDistribution = data.data.planDistribution || {};
                }
            } catch (e) {
                console.error('Failed to load stats', e);
            }
            this.loading = false;
        },
        refresh() {
            this.loadStats();
        }
    };
}
</script>
@endpush

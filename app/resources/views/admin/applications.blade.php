@extends('layouts.admin')

@section('title', 'Applications - EduSphere Admin')

@section('content')
<div x-data="queueApp()" x-init="init()">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Application Queue</h1>
        <span class="text-sm text-gray-500" x-text="`${total} applications`"></span>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-4 mb-6">
        <div class="flex flex-wrap gap-3 items-end">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs font-medium text-gray-500 mb-1">Search</label>
                <input type="text" x-model="search" @input.debounce="loadApplications" placeholder="Application ID, school name, email..."
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Status</label>
                <select x-model="status" @change="loadApplications" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white">
                    <option value="">All Statuses</option>
                    <option value="email_verified">Email Verified</option>
                    <option value="under_review">Under Review</option>
                    <option value="awaiting_applicant">Awaiting Response</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                    <option value="suspended">Suspended</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Plan</label>
                <select x-model="plan" @change="loadApplications" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white">
                    <option value="">All Plans</option>
                    <option value="free">Free Trial</option>
                    <option value="basic">Basic</option>
                    <option value="standard">Standard</option>
                    <option value="premium">Premium</option>
                    <option value="enterprise">Enterprise</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Country</label>
                <input type="text" x-model="country" @input.debounce="loadApplications" placeholder="Filter by country" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none w-36">
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 cursor-pointer select-none" @click="sortBy('applicationId')">App ID <template x-if="sortField==='applicationId'"><span x-text="sortDir==='asc'?'▲':'▼'"></span></template></th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 cursor-pointer select-none" @click="sortBy('schoolInfo.name')">School Name <template x-if="sortField==='schoolInfo.name'"><span x-text="sortDir==='asc'?'▲':'▼'"></span></template></th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Country</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Plan</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Admin</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Submitted</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Status</th>
                        <th class="text-right px-4 py-3 font-semibold text-gray-600">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <template x-for="app in applications" :key="app.applicationId">
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-mono text-xs text-blue-600 font-medium" x-text="app.applicationId"></td>
                            <td class="px-4 py-3 font-medium text-gray-900" x-text="app.schoolInfo?.name || '-'"></td>
                            <td class="px-4 py-3 text-gray-600" x-text="app.location?.country || '-'"></td>
                            <td class="px-4 py-3"><span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium" :class="planBadge(app.subscription?.plan)" x-text="app.subscription?.plan || '-'"></span></td>
                            <td class="px-4 py-3 text-gray-600"><div x-text="`${app.adminAccount?.firstName || ''} ${app.adminAccount?.lastName || ''}`"></div><div class="text-xs text-gray-400" x-text="app.adminAccount?.email || ''"></div></td>
                            <td class="px-4 py-3 text-gray-500 text-xs" x-text="formatDate(app.submittedAt || app.createdAt)"></td>
                            <td class="px-4 py-3"><span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium" :class="statusBadge(app.status)" x-text="statusLabel(app.status)"></span></td>
                            <td class="px-4 py-3 text-right">
                                <a :href="`/admin/applications/${app.applicationId}`" class="text-blue-600 hover:underline text-xs font-medium">Review</a>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="!loading && applications.length === 0">
                        <td colspan="8" class="px-4 py-12 text-center text-gray-400">No applications found</td>
                    </tr>
                    <tr x-show="loading">
                        <td colspan="8" class="px-4 py-12 text-center text-gray-400">Loading...</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="flex items-center justify-between px-4 py-3 border-t border-gray-200 bg-gray-50" x-show="totalPages > 1">
            <button @click="prevPage" :disabled="page===1" class="text-sm text-gray-600 hover:text-gray-900 disabled:opacity-50 px-3 py-1">Previous</button>
            <span class="text-sm text-gray-500" x-text="`Page ${page} of ${totalPages}`"></span>
            <button @click="nextPage" :disabled="page===totalPages" class="text-sm text-gray-600 hover:text-gray-900 disabled:opacity-50 px-3 py-1">Next</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function queueApp() {
    const API = window.EDUSPHERE_API + '/api/v1/review';

    return {
        loading: false,
        applications: [],
        page: 1,
        total: 0,
        totalPages: 1,
        search: '',
        status: '',
        plan: '',
        country: '',
        sortField: 'createdAt',
        sortDir: 'desc',

        async init() {
            const params = new URLSearchParams(window.location.search);
            this.status = params.get('status') || '';
            await this.loadApplications();
        },

        async loadApplications() {
            this.loading = true;
            const params = new URLSearchParams();
            if (this.page) params.set('page', this.page);
            if (this.search) params.set('search', this.search);
            if (this.status) params.set('status', this.status);
            if (this.plan) params.set('plan', this.plan);
            if (this.country) params.set('country', this.country);
            params.set('sort', `${this.sortDir === 'desc' ? '-' : ''}${this.sortField}`);

            try {
                const resp = await fetch(`${API}/queue?${params}`);
                if (resp.ok) {
                    const data = await resp.json();
                    this.applications = data.data.applications || [];
                    this.total = data.pagination?.total || 0;
                    this.totalPages = data.pagination?.totalPages || 1;
                }
            } catch (e) {
                console.error('Failed to load applications', e);
            }
            this.loading = false;
        },

        sortBy(field) {
            if (this.sortField === field) {
                this.sortDir = this.sortDir === 'asc' ? 'desc' : 'asc';
            } else {
                this.sortField = field;
                this.sortDir = 'asc';
            }
            this.loadApplications();
        },

        prevPage() { if (this.page > 1) { this.page--; this.loadApplications(); } },
        nextPage() { if (this.page < this.totalPages) { this.page++; this.loadApplications(); } },

        formatDate(date) {
            if (!date) return '-';
            return new Date(date).toLocaleDateString();
        },

        statusLabel(status) {
            const labels = { email_verified: 'Verified', under_review: 'Reviewing', awaiting_applicant: 'Awaiting', approved: 'Approved', rejected: 'Rejected', suspended: 'Suspended', draft: 'Draft', pending_email_verification: 'Pending' };
            return labels[status] || status;
        },

        statusBadge(status) {
            const classes = { email_verified: 'bg-yellow-100 text-yellow-700', under_review: 'bg-blue-100 text-blue-700', awaiting_applicant: 'bg-orange-100 text-orange-700', approved: 'bg-green-100 text-green-700', rejected: 'bg-red-100 text-red-700', suspended: 'bg-gray-100 text-gray-700', draft: 'bg-gray-100 text-gray-500', pending_email_verification: 'bg-purple-100 text-purple-700' };
            return classes[status] || 'bg-gray-100 text-gray-600';
        },

        planBadge(plan) {
            const classes = { free: 'bg-gray-100 text-gray-600', basic: 'bg-blue-100 text-blue-600', standard: 'bg-purple-100 text-purple-600', premium: 'bg-yellow-100 text-yellow-700', enterprise: 'bg-red-100 text-red-600' };
            return classes[plan] || 'bg-gray-100 text-gray-600';
        },
    };
}
</script>
@endpush

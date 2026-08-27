@extends('layouts.school')

@section('title', 'Report Cards')

@section('content')
<div x-data="reportCardsApp()" x-init="init()" class="max-w-7xl mx-auto">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900" x-text="reportCardLabel">Report Cards</h1>
            <p class="text-gray-500 mt-1">Archived report cards are immutable snapshots of published results.</p>
        </div>
        <button @click="openArchive" class="bg-green-600 text-white px-5 py-2.5 rounded-lg font-semibold hover:bg-green-700 transition shadow-sm inline-flex items-center gap-2">
            <span class="text-lg leading-none">+</span> Archive Report Card
        </button>
    </div>

    <template x-if="message">
        <div class="mb-4 px-4 py-3 rounded-lg text-sm font-medium" :class="messageType === 'error' ? 'bg-red-50 text-red-700' : 'bg-green-50 text-green-700'" x-text="message"></div>
    </template>

    {{-- ─── Filters ─── --}}
    <div class="bg-white rounded-xl border border-gray-200 p-4 mb-6 flex flex-wrap items-end gap-4">
        <div class="w-40">
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Academic Year</label>
            <input type="text" x-model="filters.academicYear" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm" placeholder="e.g. 2026/2027">
        </div>
        <div class="w-40">
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Term</label>
            <input type="text" x-model="filters.term" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm" placeholder="e.g. First Term">
        </div>
        <div class="w-40">
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Status</label>
            <select x-model="filters.status" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white">
                <option value="">All</option>
                <option value="published">Published</option>
                <option value="revoked">Revoked</option>
            </select>
        </div>
        <button @click="applyFilters" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700">Apply</button>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Student</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Period</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Version</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Average</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Grade</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Archived</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    <template x-for="rc in archives" :key="rc._id">
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <p class="text-sm font-semibold text-gray-900" x-text="rc.studentSnapshot.fullName"></p>
                                <p class="text-xs text-gray-500" x-text="rc.studentSnapshot.studentId"></p>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                <p x-text="rc.term"></p>
                                <p class="text-xs text-gray-500" x-text="rc.academicYear"></p>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600" x-text="'v' + rc.version"></td>
                            <td class="px-6 py-4 text-sm font-semibold text-gray-900" x-text="rc.totals.average.toFixed(2)"></td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full" :class="rc.totals.grade === 'F' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700'" x-text="rc.totals.grade || '—'"></span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full" :class="rc.status === 'published' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-500'" x-text="rc.status"></span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500" x-text="new Date(rc.archivedAt).toLocaleDateString()"></td>
                            <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                <button @click="viewArchive(rc)" class="text-blue-600 hover:text-blue-800 text-sm font-medium">View</button>
                                <button @click="verifyArchive(rc)" class="text-green-600 hover:text-green-800 text-sm font-medium">Verify</button>
                                <button x-show="rc.status === 'published'" @click="revokeArchive(rc)" class="text-red-600 hover:text-red-800 text-sm font-medium">Revoke</button>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="loading && archives.length === 0">
                        <td colspan="8" class="px-6 py-10 text-center text-sm text-gray-500">Loading report cards...</td>
                    </tr>
                    <tr x-show="!loading && archives.length === 0">
                        <td colspan="8" class="px-6 py-10 text-center text-sm text-gray-500">No archived report cards yet. Click "Archive Report Card" to create an immutable snapshot.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="flex items-center justify-between mt-4 text-sm text-gray-500" x-show="totalPages > 1">
        <span x-text="`Page ${page} of ${totalPages} (${total} total)`"></span>
        <div class="space-x-2">
            <button @click="goPage(page - 1)" :disabled="page <= 1" class="px-3 py-1.5 border border-gray-300 rounded-lg disabled:opacity-40">Prev</button>
            <button @click="goPage(page + 1)" :disabled="page >= totalPages" class="px-3 py-1.5 border border-gray-300 rounded-lg disabled:opacity-40">Next</button>
        </div>
    </div>

    {{-- ─── Archive Modal ─── --}}
    <div x-show="showArchive" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/40" @click="showArchive = false"></div>
        <div class="relative bg-white rounded-xl shadow-xl w-full max-w-3xl max-h-[90vh] overflow-y-auto p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-1">Archive Report Card</h2>
            <p class="text-sm text-gray-500 mb-5">Creates an immutable snapshot of a student's published results.</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Student ID <span class="text-red-500">*</span></label>
                    <input type="text" x-model="form.studentId" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="Mongo ObjectId of the student">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Class Name</label>
                    <input type="text" x-model="form.className" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="e.g. Form Three">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Academic Year <span class="text-red-500">*</span></label>
                    <input type="text" x-model="form.academicYear" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="e.g. 2026/2027">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Term <span class="text-red-500">*</span></label>
                    <input type="text" x-model="form.term" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="e.g. First Term">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Stream</label>
                    <input type="text" x-model="form.stream" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="e.g. Science">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                    <input type="text" x-model="form.department" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="Optional">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Position</label>
                    <input type="number" x-model.number="form.position" min="0" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Class Size</label>
                    <input type="number" x-model.number="form.classSize" min="0" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg">
                </div>
            </div>

            <h3 class="font-semibold text-gray-900 mb-3">Subject Results</h3>
            <template x-for="(s, si) in form.subjects" :key="si">
                <div class="border rounded-xl p-4 mb-3">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="text-sm font-semibold text-gray-700" x-text="`Subject ${si + 1}`"></h4>
                        <button type="button" @click="form.subjects.splice(si, 1)" class="text-sm text-red-500 hover:underline" x-show="form.subjects.length > 1">Remove</button>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Subject</label>
                            <input type="text" x-model="s.subject" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm" placeholder="Mathematics">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Code</label>
                            <input type="text" x-model="s.code" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm" placeholder="MATH">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Score</label>
                            <input type="number" x-model.number="s.score" min="0" max="100" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Position</label>
                            <input type="number" x-model.number="s.position" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        </div>
                    </div>
                </div>
            </template>
            <button type="button" @click="form.subjects.push({ subject: '', code: '', score: 0, position: 0 })" class="text-blue-600 text-sm font-medium hover:underline">+ Add Subject</button>

            <label class="flex items-center gap-2 mt-5 mb-5">
                <input type="checkbox" x-model="form.forceVersion" class="rounded border-gray-300 text-blue-600">
                <span class="text-sm text-gray-700">Create a new version even if a published snapshot already exists for this period.</span>
            </label>

            <div class="flex justify-end gap-3">
                <button @click="showArchive = false" class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</button>
                <button @click="saveArchive" :disabled="saving" class="px-5 py-2.5 bg-green-600 text-white rounded-lg text-sm font-semibold hover:bg-green-700 disabled:opacity-50">
                    <span x-text="saving ? 'Archiving...' : 'Archive Report Card'"></span>
                </button>
            </div>
        </div>
    </div>

    {{-- ─── View Modal ─── --}}
    <div x-show="showView" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/40" @click="showView = false"></div>
        <div class="relative bg-white rounded-xl shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-1" x-text="viewing ? viewing.studentSnapshot.fullName : ''"></h2>
            <p class="text-sm text-gray-500 mb-5" x-text="viewing ? viewing.term + ' • ' + viewing.academicYear + ' • v' + viewing.version : ''"></p>
            <template x-if="viewing">
                <div class="space-y-5">
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-sm">
                        <div><p class="text-xs text-gray-500">Student ID</p><p class="font-medium text-gray-900" x-text="viewing.studentSnapshot.studentId"></p></div>
                        <div><p class="text-xs text-gray-500">Class</p><p class="font-medium text-gray-900" x-text="viewing.studentSnapshot.className || '—'"></p></div>
                        <div><p class="text-xs text-gray-500">Stream</p><p class="font-medium text-gray-900" x-text="viewing.studentSnapshot.stream || '—'"></p></div>
                        <div><p class="text-xs text-gray-500">Department</p><p class="font-medium text-gray-900" x-text="viewing.studentSnapshot.department || '—'"></p></div>
                        <div><p class="text-xs text-gray-500">Average</p><p class="font-medium text-gray-900" x-text="viewing.totals.average.toFixed(2)"></p></div>
                        <div><p class="text-xs text-gray-500">Grade</p><p class="font-medium text-gray-900" x-text="viewing.totals.grade || '—'"></p></div>
                        <div><p class="text-xs text-gray-500">Position</p><p class="font-medium text-gray-900" x-text="viewing.totals.position || '—'"></p></div>
                        <div><p class="text-xs text-gray-500">Class Average</p><p class="font-medium text-gray-900" x-text="viewing.totals.classAverage || '—'"></p></div>
                        <div><p class="text-xs text-gray-500">Promotion</p><p class="font-medium text-gray-900" x-text="viewing.totals.promotionStatus || '—'"></p></div>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900 mb-2">Results</h3>
                        <table class="min-w-full divide-y divide-gray-200 border rounded-lg overflow-hidden">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Subject</th>
                                    <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Score</th>
                                    <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Grade</th>
                                    <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Remark</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <template x-for="sub in viewing.subjects" :key="sub.subject">
                                    <tr>
                                        <td class="px-4 py-2 text-sm text-gray-900" x-text="sub.subject"></td>
                                        <td class="px-4 py-2 text-sm text-gray-600" x-text="sub.score"></td>
                                        <td class="px-4 py-2 text-sm text-gray-600" x-text="sub.grade"></td>
                                        <td class="px-4 py-2 text-sm text-gray-500" x-text="sub.remark"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-xs text-gray-400 flex items-center justify-between">
                        <span>Checksum: <span class="font-mono" x-text="viewing.checksum"></span></span>
                        <span x-text="'Archived ' + new Date(viewing.archivedAt).toLocaleString()"></span>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>

<script>
function reportCardsApp() {
    const API = window.EDUSPHERE_API + '/api/v1/school/report-cards';

    const school = JSON.parse(localStorage.getItem('edusphere_school') || '{}');

    return {
        archives: [],
        loading: false,
        saving: false,
        page: 1,
        total: 0,
        totalPages: 1,
        filters: { academicYear: '', term: '', status: '' },
        showArchive: false,
        showView: false,
        viewing: null,
        message: '',
        messageType: 'success',
        reportCardLabel: 'Report Cards',
        form: {
            studentId: '',
            className: '',
            academicYear: '',
            term: '',
            stream: '',
            department: '',
            position: 0,
            classSize: 0,
            forceVersion: false,
            subjects: [{ subject: '', code: '', score: 0, position: 0 }],
        },

        defaultForm() {
            return {
                studentId: '',
                className: '',
                academicYear: '',
                term: '',
                stream: '',
                department: '',
                position: 0,
                classSize: 0,
                forceVersion: false,
                subjects: [{ subject: '', code: '', score: 0, position: 0 }],
            };
        },

        async init() {
            this.loadProfile();
            await this.fetchArchives();
        },

        async loadProfile() {
            try {
                const setup = JSON.parse(localStorage.getItem('edusphere_setup') || '{}');
                if (setup.academicCalendar) {
                    this.form.academicYear = setup.academicCalendar.academicYear || '';
                    const activeTerm = (setup.academicCalendar.terms || []).find(t => t.status === 'active');
                    this.form.term = activeTerm ? activeTerm.name : '';
                }
            } catch (e) {}
        },

        headers() {
            return { 'Authorization': 'Bearer ' + (localStorage.getItem('edusphere_token') || '') };
        },

        queryString() {
            const params = new URLSearchParams();
            if (this.filters.academicYear) params.set('academicYear', this.filters.academicYear);
            if (this.filters.term) params.set('term', this.filters.term);
            if (this.filters.status) params.set('status', this.filters.status);
            params.set('page', this.page);
            params.set('limit', 20);
            return params.toString();
        },

        async fetchArchives() {
            this.loading = true;
            try {
                const resp = await fetch(`${API}?${this.queryString()}`, { headers: this.headers() });
                const result = await resp.json();
                if (resp.ok) {
                    this.archives = result.data.items || [];
                    this.total = result.data.total || 0;
                    this.page = result.data.page || 1;
                    this.totalPages = result.data.totalPages || 1;
                } else if (result.message) {
                    this.showError(result.message);
                }
            } catch (e) { console.warn('Failed to load report cards', e); }
            this.loading = false;
        },

        applyFilters() { this.page = 1; this.fetchArchives(); },
        goPage(p) { if (p >= 1 && p <= this.totalPages) { this.page = p; this.fetchArchives(); } },

        openArchive() {
            this.form = this.defaultForm();
            this.loadProfile();
            this.message = '';
            this.showArchive = true;
        },

        async saveArchive() {
            if (!this.form.studentId.trim()) { this.showError('Student ID is required'); return; }
            if (!this.form.academicYear.trim()) { this.showError('Academic Year is required'); return; }
            if (!this.form.term.trim()) { this.showError('Term is required'); return; }
            const subjects = this.form.subjects.filter(s => s.subject.trim());
            if (subjects.length === 0) { this.showError('Add at least one subject result'); return; }
            this.saving = true;
            try {
                const body = { ...this.form, subjects };
                delete body.forceVersion;
                if (this.form.forceVersion) body.forceVersion = true;
                const resp = await fetch(`${API}/archive`, {
                    method: 'POST',
                    headers: { ...this.headers(), 'Content-Type': 'application/json' },
                    body: JSON.stringify(body),
                });
                const result = await resp.json();
                if (resp.ok) {
                    this.showArchive = false;
                    this.message = result.message || 'Report card archived';
                    this.messageType = 'success';
                    await this.fetchArchives();
                } else {
                    this.showError(result.message || 'Archive failed');
                }
            } catch (e) { this.showError('Network error. Please try again.'); }
            this.saving = false;
        },

        viewArchive(rc) {
            this.viewing = rc;
            this.showView = true;
        },

        async verifyArchive(rc) {
            try {
                const resp = await fetch(`${API}/${rc._id}/verify`, { headers: this.headers() });
                const result = await resp.json();
                if (resp.ok) {
                    this.showError(result.data.valid ? 'Checksum valid — snapshot has not been tampered with.' : 'Checksum mismatch — snapshot has been altered.');
                    this.messageType = result.data.valid ? 'success' : 'error';
                } else {
                    this.showError(result.message || 'Verify failed');
                }
            } catch (e) { this.showError('Network error. Please try again.'); }
        },

        async revokeArchive(rc) {
            const reason = prompt(`Revoke report card for ${rc.studentSnapshot.fullName}? Enter a reason:`, 'Incorrect result published');
            if (reason === null) return;
            try {
                const resp = await fetch(`${API}/${rc._id}/revoke`, {
                    method: 'POST',
                    headers: { ...this.headers(), 'Content-Type': 'application/json' },
                    body: JSON.stringify({ reason }),
                });
                const result = await resp.json();
                if (resp.ok) {
                    this.message = result.message || 'Report card revoked';
                    this.messageType = 'success';
                    await this.fetchArchives();
                } else {
                    this.showError(result.message || 'Revoke failed');
                }
            } catch (e) { this.showError('Network error. Please try again.'); }
        },

        showError(msg) {
            this.message = msg;
            this.messageType = 'error';
        },
    };
}
</script>
@endsection

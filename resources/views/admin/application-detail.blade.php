@extends('layouts.admin')

@section('title', 'Application Review - EduSphere Admin')

@section('content')
<div x-data="detailApp()" x-init="init()">
    <div class="flex items-center justify-between mb-6">
        <div>
            <a href="{{ route('admin.applications') }}" class="text-sm text-blue-600 hover:underline mb-2 inline-block">&larr; Back to Queue</a>
            <h1 class="text-2xl font-bold text-gray-900" x-text="app.applicationId || '{{ $applicationId }}'"></h1>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-block px-3 py-1 rounded-full text-sm font-medium" :class="statusBadge(app.status)" x-text="statusLabel(app.status)"></span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">School Information</h2>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div><dt class="text-xs font-medium text-gray-500">School Name</dt><dd class="text-sm font-medium text-gray-900 mt-0.5" x-text="app.schoolInfo?.name || '-'"></dd></div>
                    <div><dt class="text-xs font-medium text-gray-500">School Type</dt><dd class="text-sm text-gray-900 mt-0.5"><template x-for="t in (app.schoolInfo?.type || [])" x-key="t"><span class="inline-block bg-blue-50 text-blue-700 text-xs px-2 py-0.5 rounded mr-1 mb-1" x-text="t"></span></template></dd></div>
                    <div><dt class="text-xs font-medium text-gray-500">Ownership</dt><dd class="text-sm text-gray-900 mt-0.5 capitalize" x-text="app.schoolInfo?.ownership || '-'"></dd></div>
                    <div><dt class="text-xs font-medium text-gray-500">Year Established</dt><dd class="text-sm text-gray-900 mt-0.5" x-text="app.schoolInfo?.yearEstablished || '-'"></dd></div>
                    <div><dt class="text-xs font-medium text-gray-500">Registration Number</dt><dd class="text-sm text-gray-900 mt-0.5" x-text="app.schoolInfo?.registrationNumber || '-'"></dd></div>
                    <div><dt class="text-xs font-medium text-gray-500">Motto</dt><dd class="text-sm text-gray-900 mt-0.5 italic" x-text="app.schoolInfo?.motto || '-'"></dd></div>
                    <div><dt class="text-xs font-medium text-gray-500">School Email</dt><dd class="text-sm text-gray-900 mt-0.5" x-text="app.schoolInfo?.email || '-'"></dd></div>
                    <div><dt class="text-xs font-medium text-gray-500">School Phone</dt><dd class="text-sm text-gray-900 mt-0.5" x-text="app.schoolInfo?.phone || '-'"></dd></div>
                    <div class="sm:col-span-2"><dt class="text-xs font-medium text-gray-500">Website</dt><dd class="text-sm text-blue-600 mt-0.5"><a :href="app.schoolInfo?.website" target="_blank" x-text="app.schoolInfo?.website || '-'"></a></dd></div>
                </dl>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Location</h2>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div><dt class="text-xs font-medium text-gray-500">Country</dt><dd class="text-sm text-gray-900 mt-0.5" x-text="app.location?.country || '-'"></dd></div>
                    <div><dt class="text-xs font-medium text-gray-500">Region</dt><dd class="text-sm text-gray-900 mt-0.5" x-text="app.location?.region || '-'"></dd></div>
                    <div><dt class="text-xs font-medium text-gray-500">Division</dt><dd class="text-sm text-gray-900 mt-0.5" x-text="app.location?.division || '-'"></dd></div>
                    <div><dt class="text-xs font-medium text-gray-500">Subdivision</dt><dd class="text-sm text-gray-900 mt-0.5" x-text="app.location?.subdivision || '-'"></dd></div>
                    <div><dt class="text-xs font-medium text-gray-500">City</dt><dd class="text-sm text-gray-900 mt-0.5" x-text="app.location?.city || '-'"></dd></div>
                    <div><dt class="text-xs font-medium text-gray-500">Postal Code</dt><dd class="text-sm text-gray-900 mt-0.5" x-text="app.location?.postalCode || '-'"></dd></div>
                    <div class="sm:col-span-2"><dt class="text-xs font-medium text-gray-500">Street Address</dt><dd class="text-sm text-gray-900 mt-0.5" x-text="app.location?.streetAddress || '-'"></dd></div>
                    <div><dt class="text-xs font-medium text-gray-500">GPS Coordinates</dt><dd class="text-sm text-gray-900 mt-0.5" x-text="gpsText()"></dd></div>
                </dl>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">School Administrator</h2>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div><dt class="text-xs font-medium text-gray-500">Full Name</dt><dd class="text-sm font-medium text-gray-900 mt-0.5" x-text="`${app.adminAccount?.firstName || ''} ${app.adminAccount?.lastName || ''}`"></dd></div>
                    <div><dt class="text-xs font-medium text-gray-500">Position</dt><dd class="text-sm text-gray-900 mt-0.5 capitalize" x-text="app.adminAccount?.position || '-'"></dd></div>
                    <div><dt class="text-xs font-medium text-gray-500">Email</dt><dd class="text-sm text-gray-900 mt-0.5" x-text="app.adminAccount?.email || '-'"></dd></div>
                    <div><dt class="text-xs font-medium text-gray-500">Phone</dt><dd class="text-sm text-gray-900 mt-0.5" x-text="app.adminAccount?.phone || '-'"></dd></div>
                    <div><dt class="text-xs font-medium text-gray-500">Email Verified</dt><dd class="text-sm mt-0.5"><span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium" :class="app.verifiedAt ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'" x-text="app.verifiedAt ? 'Yes' : 'No'"></span></dd></div>
                </dl>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Subscription</h2>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div><dt class="text-xs font-medium text-gray-500">Selected Plan</dt><dd class="text-sm font-medium text-gray-900 mt-0.5 capitalize" x-text="app.subscription?.plan || '-'"></dd></div>
                    <div><dt class="text-xs font-medium text-gray-500">Price</dt><dd class="text-sm text-gray-900 mt-0.5" x-text="`$${app.subscription?.price || 0}`"></dd></div>
                </dl>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Registration Metadata</h2>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div><dt class="text-xs font-medium text-gray-500">Application ID</dt><dd class="text-sm font-mono text-gray-900 mt-0.5" x-text="app.applicationId || '-'"></dd></div>
                    <div><dt class="text-xs font-medium text-gray-500">Submitted At</dt><dd class="text-sm text-gray-900 mt-0.5" x-text="formatDate(app.submittedAt)"></dd></div>
                    <div><dt class="text-xs font-medium text-gray-500">Verified At</dt><dd class="text-sm text-gray-900 mt-0.5" x-text="formatDate(app.verifiedAt)"></dd></div>
                    <div><dt class="text-xs font-medium text-gray-500">Approved At</dt><dd class="text-sm text-gray-900 mt-0.5" x-text="formatDate(app.approvedAt)"></dd></div>
                </dl>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Audit Log</h2>
                <div x-show="auditLog.length === 0" class="text-sm text-gray-400 text-center py-4">No audit records yet</div>
                <div class="space-y-3" x-show="auditLog.length > 0">
                    <template x-for="entry in auditLog" :key="entry._id">
                        <div class="flex items-start gap-3 text-sm border-b border-gray-100 pb-3">
                            <div class="w-2 h-2 rounded-full mt-1.5 flex-shrink-0" :class="actionColor(entry.action)"></div>
                            <div class="flex-1">
                                <p class="font-medium text-gray-700 capitalize" x-text="entry.action.replace('_', ' ')"></p>
                                <p class="text-gray-500 text-xs" x-text="entry.note || entry.reason || ''"></p>
                                <p class="text-gray-400 text-xs mt-0.5">
                                    <span x-text="entry.adminName || 'System'"></span>
                                    &middot;
                                    <span x-text="formatDate(entry.createdAt)"></span>
                                </p>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Actions</h3>
                <div class="space-y-2">
                    <button @click="startReview" x-show="canStartReview()" :disabled="actionLoading" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-700 transition" x-text="actionLoading ? '...' : 'Start Review'"></button>
                    <button @click="approveApp" x-show="canApprove()" :disabled="actionLoading" class="w-full bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-green-700 transition" x-text="actionLoading ? '...' : 'Approve'"></button>
                    <button @click="showReject = true" x-show="canReject()" class="w-full bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-red-700 transition">Reject</button>
                    <button @click="showRequestInfo = true" x-show="canRequestInfo()" class="w-full bg-yellow-500 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-yellow-600 transition">Request Info</button>
                    <button @click="showSuspend = true" x-show="canSuspend()" class="w-full bg-gray-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-gray-700 transition">Suspend</button>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Internal Notes</h3>
                <div class="space-y-2 mb-3">
                    <template x-for="note in internalNotes" :key="note._id">
                        <div class="bg-gray-50 rounded-lg p-3 text-sm">
                            <p class="text-gray-600" x-text="note.note"></p>
                            <p class="text-gray-400 text-xs mt-1"><span x-text="note.adminName"></span> &middot; <span x-text="formatDate(note.createdAt)"></span></p>
                        </div>
                    </template>
                    <p x-show="internalNotes.length === 0" class="text-xs text-gray-400 text-center py-2">No internal notes</p>
                </div>
                <div class="flex gap-2">
                    <input type="text" x-model="newNote" placeholder="Add a note..." class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                    <button @click="addNote" :disabled="!newNote.trim()" class="bg-blue-600 text-white px-3 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition">Add</button>
                </div>
            </div>
        </div>
    </div>

    <div x-show="showReject" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" @click.self="showReject = false">
        <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4 shadow-xl">
            <h3 class="text-lg font-semibold text-gray-900 mb-3">Reject Application</h3>
            <p class="text-sm text-gray-500 mb-4">Provide a reason for rejecting this application.</p>
            <textarea x-model="rejectReason" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none mb-3" placeholder="Rejection reason..."></textarea>
            <p x-show="rejectError" class="text-xs text-red-500 mb-2" x-text="rejectError"></p>
            <div class="flex gap-2 justify-end">
                <button @click="showReject = false" class="px-4 py-2 text-sm text-gray-600 hover:text-gray-900">Cancel</button>
                <button @click="rejectApp" :disabled="actionLoading" class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-semibold hover:bg-red-700 transition" x-text="actionLoading ? 'Rejecting...' : 'Confirm Reject'"></button>
            </div>
        </div>
    </div>

    <div x-show="showRequestInfo" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" @click.self="showRequestInfo = false">
        <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4 shadow-xl">
            <h3 class="text-lg font-semibold text-gray-900 mb-3">Request Information</h3>
            <p class="text-sm text-gray-500 mb-4">Describe what additional information you need from the applicant.</p>
            <textarea x-model="requestMessage" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 outline-none mb-3" placeholder="Describe the information needed..."></textarea>
            <p x-show="requestError" class="text-xs text-red-500 mb-2" x-text="requestError"></p>
            <div class="flex gap-2 justify-end">
                <button @click="showRequestInfo = false" class="px-4 py-2 text-sm text-gray-600 hover:text-gray-900">Cancel</button>
                <button @click="submitRequestInfo" :disabled="actionLoading" class="px-4 py-2 bg-yellow-500 text-white rounded-lg text-sm font-semibold hover:bg-yellow-600 transition" x-text="actionLoading ? 'Sending...' : 'Send Request'"></button>
            </div>
        </div>
    </div>

    <div x-show="showSuspend" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" @click.self="showSuspend = false">
        <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4 shadow-xl">
            <h3 class="text-lg font-semibold text-gray-900 mb-3">Suspend Application</h3>
            <p class="text-sm text-gray-500 mb-4">Provide a reason for suspending this application.</p>
            <textarea x-model="suspendReason" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-gray-500 focus:border-gray-500 outline-none mb-3" placeholder="Suspension reason..."></textarea>
            <p x-show="suspendError" class="text-xs text-red-500 mb-2" x-text="suspendError"></p>
            <div class="flex gap-2 justify-end">
                <button @click="showSuspend = false" class="px-4 py-2 text-sm text-gray-600 hover:text-gray-900">Cancel</button>
                <button @click="submitSuspend" :disabled="actionLoading" class="px-4 py-2 bg-gray-600 text-white rounded-lg text-sm font-semibold hover:bg-gray-700 transition" x-text="actionLoading ? 'Suspending...' : 'Confirm Suspend'"></button>
            </div>
        </div>
    </div>

    <div x-show="showSuccess" class="fixed bottom-4 right-4 bg-green-600 text-white px-4 py-3 rounded-lg shadow-lg text-sm z-50" x-text="successMsg"></div>
    <div x-show="showError" class="fixed bottom-4 right-4 bg-red-600 text-white px-4 py-3 rounded-lg shadow-lg text-sm z-50" x-text="errorMsg"></div>
</div>
@endsection

@push('scripts')
<script>
function detailApp() {
    const applicationId = '{{ $applicationId }}';
    const API = window.EDUSPHERE_API + '/api/v1/review';

    return {
        app: {},
        auditLog: [],
        internalNotes: [],
        actionLoading: false,

        showReject: false,
        rejectReason: '',
        rejectError: '',

        showRequestInfo: false,
        requestMessage: '',
        requestError: '',

        showSuspend: false,
        suspendReason: '',
        suspendError: '',

        newNote: '',
        showSuccess: false,
        showError: false,
        successMsg: '',
        errorMsg: '',

        async init() {
            await this.loadDetail();
        },

        async loadDetail() {
            try {
                const resp = await fetch(`${API}/application/${applicationId}`);
                if (resp.ok) {
                    const data = await resp.json();
                    this.app = data.data.registration || {};
                    this.auditLog = data.data.auditLog?.records || [];
                    this.internalNotes = this.auditLog.filter(e => e.isInternal && e.action === 'note_added');
                }
            } catch (e) {
                console.error('Failed to load detail', e);
            }
        },

        canStartReview() { return this.app.status === 'email_verified'; },
        canApprove() { return ['email_verified', 'under_review', 'awaiting_applicant'].includes(this.app.status); },
        canReject() { return ['email_verified', 'under_review', 'awaiting_applicant'].includes(this.app.status); },
        canRequestInfo() { return ['email_verified', 'under_review'].includes(this.app.status); },
        canSuspend() { return ['email_verified', 'under_review', 'awaiting_applicant'].includes(this.app.status); },

        async startReview() {
            this.actionLoading = true;
            try {
                const resp = await fetch(`${API}/application/${applicationId}/start`, { method: 'POST' });
                const data = await resp.json();
                if (resp.ok) { this.app.status = 'under_review'; this.notify('Review started'); }
                else { this.notify(data.message || 'Failed to start review', true); }
            } catch (e) { this.notify('Network error', true); }
            this.actionLoading = false;
            await this.loadDetail();
        },

        async approveApp() {
            this.actionLoading = true;
            try {
                const resp = await fetch(`${API}/application/${applicationId}/approve`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ note: '' }),
                });
                const data = await resp.json();
                if (resp.ok) { this.app.status = 'approved'; this.notify('Application approved successfully'); }
                else { this.notify(data.message || 'Approval failed', true); }
            } catch (e) { this.notify('Network error', true); }
            this.actionLoading = false;
            await this.loadDetail();
        },

        rejectApp() {
            if (!this.rejectReason || this.rejectReason.trim().length < 5) {
                this.rejectError = 'Provide a reason (min 5 characters)';
                return;
            }
            this.rejectError = '';
            this.actionLoading = true;
            fetch(`${API}/application/${applicationId}/reject`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ reason: this.rejectReason }),
            })
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success') {
                    this.showReject = false;
                    this.app.status = 'rejected';
                    this.notify('Application rejected');
                    this.loadDetail();
                } else {
                    this.rejectError = data.message || 'Rejection failed';
                }
            })
            .catch(() => { this.rejectError = 'Network error'; })
            .finally(() => { this.actionLoading = false; });
        },

        submitRequestInfo() {
            if (!this.requestMessage || this.requestMessage.trim().length < 5) {
                this.requestError = 'Describe what information is needed (min 5 characters)';
                return;
            }
            this.requestError = '';
            this.actionLoading = true;
            fetch(`${API}/application/${applicationId}/request-info`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ requestMessage: this.requestMessage }),
            })
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success') {
                    this.showRequestInfo = false;
                    this.app.status = 'awaiting_applicant';
                    this.notify('Information requested');
                    this.loadDetail();
                } else {
                    this.requestError = data.message || 'Request failed';
                }
            })
            .catch(() => { this.requestError = 'Network error'; })
            .finally(() => { this.actionLoading = false; });
        },

        submitSuspend() {
            if (!this.suspendReason || this.suspendReason.trim().length < 5) {
                this.suspendError = 'Provide a reason (min 5 characters)';
                return;
            }
            this.suspendError = '';
            this.actionLoading = true;
            fetch(`${API}/application/${applicationId}/suspend`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ reason: this.suspendReason }),
            })
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success') {
                    this.showSuspend = false;
                    this.app.status = 'suspended';
                    this.notify('Application suspended');
                    this.loadDetail();
                } else {
                    this.suspendError = data.message || 'Suspension failed';
                }
            })
            .catch(() => { this.suspendError = 'Network error'; })
            .finally(() => { this.actionLoading = false; });
        },

        async addNote() {
            if (!this.newNote.trim()) return;
            try {
                const resp = await fetch(`${API}/application/${applicationId}/notes`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ note: this.newNote, isInternal: true }),
                });
                if (resp.ok) {
                    this.newNote = '';
                    this.notify('Note added');
                    this.loadDetail();
                }
            } catch (e) { this.notify('Failed to add note', true); }
        },

        notify(msg, isError = false) {
            if (isError) { this.errorMsg = msg; this.showError = true; setTimeout(() => this.showError = false, 3000); }
            else { this.successMsg = msg; this.showSuccess = true; setTimeout(() => this.showSuccess = false, 3000); }
        },

        gpsText() {
            const g = this.app.location?.gpsCoordinates;
            if (g && g.lat && g.lng) return `${g.lat}, ${g.lng}`;
            return '-';
        },

        formatDate(date) {
            if (!date) return '-';
            return new Date(date).toLocaleString();
        },

        statusLabel(status) {
            const labels = { email_verified: 'Verified', under_review: 'Reviewing', awaiting_applicant: 'Awaiting Response', approved: 'Approved', rejected: 'Rejected', suspended: 'Suspended', draft: 'Draft', pending_email_verification: 'Pending Verification' };
            return labels[status] || status;
        },

        statusBadge(status) {
            const classes = { email_verified: 'bg-yellow-100 text-yellow-700', under_review: 'bg-blue-100 text-blue-700', awaiting_applicant: 'bg-orange-100 text-orange-700', approved: 'bg-green-100 text-green-700', rejected: 'bg-red-100 text-red-700', suspended: 'bg-gray-100 text-gray-700' };
            return classes[status] || 'bg-gray-100 text-gray-600';
        },

        actionColor(action) {
            const colors = { approved: 'bg-green-500', rejected: 'bg-red-500', requested_info: 'bg-yellow-500', suspended: 'bg-gray-500', note_added: 'bg-blue-500', status_change: 'bg-blue-500' };
            return colors[action] || 'bg-gray-400';
        },
    };
}
</script>
@endpush

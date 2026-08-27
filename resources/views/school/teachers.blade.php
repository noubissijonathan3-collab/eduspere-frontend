@extends('layouts.school')

@section('title', 'Teacher Management')

@section('content')
<div x-data="teachersApp()" x-init="init()" class="max-w-7xl mx-auto">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900" x-text="teacherLabel">Teacher Management</h1>
            <p class="text-gray-500 mt-1">Create and manage teaching staff for your school.</p>
        </div>
        <button @click="openCreate" class="bg-green-600 text-white px-5 py-2.5 rounded-lg font-semibold hover:bg-green-700 transition shadow-sm inline-flex items-center gap-2">
            <span class="text-lg leading-none">+</span> New Teacher
        </button>
    </div>

    <template x-if="message">
        <div class="mb-4 px-4 py-3 rounded-lg text-sm font-medium" :class="messageType === 'error' ? 'bg-red-50 text-red-700' : 'bg-green-50 text-green-700'" x-text="message"></div>
    </template>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Teacher</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Staff ID</th>
                        <th x-show="usesDepartments" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Department</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Subjects</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Contact</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    <template x-for="t in teachers" :key="t._id">
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <p class="text-sm font-semibold text-gray-900" x-text="fullName(t)"></p>
                                <p class="text-xs text-gray-500" x-text="t.qualification || '—'"></p>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600" x-text="t.staffId || '—'"></td>
                            <td x-show="usesDepartments" class="px-6 py-4 text-sm text-gray-600" x-text="t.department || '—'"></td>
                            <td class="px-6 py-4 text-sm text-gray-600 max-w-xs">
                                <div class="flex flex-wrap gap-1">
                                    <template x-for="s in (t.subjects || [])" :key="s">
                                        <span class="px-2 py-0.5 bg-gray-100 text-gray-600 text-xs rounded-full" x-text="s"></span>
                                    </template>
                                    <template x-if="!t.subjects || t.subjects.length === 0">
                                        <span class="text-gray-400">—</span>
                                    </template>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                <p x-text="t.phone || '—'"></p>
                                <p class="text-xs text-gray-400" x-text="t.email || ''"></p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full" :class="t.status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'" x-text="t.status === 'active' ? 'Active' : 'Inactive'"></span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button @click="openEdit(t)" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Edit</button>
                                <button @click="removeTeacher(t)" class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</button>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="loading && teachers.length === 0">
                        <td colspan="7" class="px-6 py-10 text-center text-sm text-gray-500">Loading teachers...</td>
                    </tr>
                    <tr x-show="!loading && teachers.length === 0">
                        <td colspan="7" class="px-6 py-10 text-center text-sm text-gray-500">No teachers yet. Click "New Teacher" to create one.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- ─── Modal ─── --}}
    <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/40" @click="showModal = false"></div>
        <div class="relative bg-white rounded-xl shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-5" x-text="editingId ? 'Edit Teacher' : 'New Teacher'"></h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">First Name <span class="text-red-500">*</span></label>
                    <input type="text" x-model="form.firstName" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="e.g. John">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Last Name <span class="text-red-500">*</span></label>
                    <input type="text" x-model="form.lastName" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="e.g. Doe">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Staff ID</label>
                    <input type="text" x-model="form.staffId" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="e.g. TCH-001">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Gender</label>
                    <select x-model="form.gender" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-white">
                        <option value="">Select</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                </div>
                <div x-show="usesDepartments">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                    <select x-model="form.department" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-white">
                        <option value="">Select</option>
                        <template x-for="d in departments" :key="d.name">
                            <option :value="d.name" x-text="d.name" x-show="d.status === 'active'"></option>
                        </template>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Qualification</label>
                    <select x-model="form.qualification" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-white">
                        <option value="">Select qualification</option>
                        <option value="Certificate">Certificate</option>
                        <option value="Diploma">Diploma</option>
                        <option value="HND">HND (Higher National Diploma)</option>
                        <option value="Bachelor's Degree">Bachelor's Degree (B.Sc / B.A / B.Ed)</option>
                        <option value="PGDE">PGDE (Postgraduate Diploma in Education)</option>
                        <option value="Master's Degree">Master's Degree (M.Sc / M.A / M.Ed)</option>
                        <option value="PhD">PhD / Doctorate</option>
                        <option value="Professional Certification">Professional Certification</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                    <input type="text" x-model="form.phone" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="e.g. +237 6XX XXX XXX">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" x-model="form.email" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="teacher@school.com">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Assigned Classes</label>
                    <input type="text" x-model="classesInput" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="Comma separated, e.g. Form One, Form Two">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select x-model="form.status" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-white">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Subject Specializations</label>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="sub in subjects" :key="sub.name">
                            <label class="flex items-center gap-1 text-sm" x-show="sub.name">
                                <input type="checkbox" :value="sub.name" x-model="form.subjects" class="rounded border-gray-300 text-blue-600">
                                <span x-text="sub.name"></span>
                            </label>
                        </template>
                        <template x-if="!subjects || subjects.length === 0">
                            <p class="text-sm text-gray-400">No subjects configured yet. Create subjects first to assign specializations.</p>
                        </template>
                    </div>
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-6">
                <button @click="showModal = false" class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</button>
                <button @click="saveTeacher" :disabled="saving" class="px-5 py-2.5 bg-green-600 text-white rounded-lg text-sm font-semibold hover:bg-green-700 disabled:opacity-50">
                    <span x-text="saving ? 'Saving...' : (editingId ? 'Update Teacher' : 'Create Teacher')"></span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function teachersApp() {
    const API = window.EDUSPHERE_API + '/api/v1/school/teachers';
    const SETUP_API = window.EDUSPHERE_API + '/api/v1/school/setup';

    return {
        teachers: [],
        departments: [],
        subjects: [],
        loading: false,
        saving: false,
        showModal: false,
        editingId: null,
        message: '',
        messageType: 'success',
        usesDepartments: true,
        teacherLabel: 'Teachers',
        classesInput: '',
        form: { staffId: '', firstName: '', lastName: '', gender: '', email: '', phone: '', department: '', subjects: [], classes: [], qualification: '', status: 'active' },

        async init() {
            await this.loadProfile();
            await Promise.all([this.fetchTeachers(), this.fetchDepartments(), this.fetchSubjects()]);
        },

        headers() {
            return { 'Authorization': 'Bearer ' + (localStorage.getItem('edusphere_token') || '') };
        },

        fullName(t) {
            return [t.firstName, t.lastName].filter(Boolean).join(' ').trim() || '—';
        },

        async loadProfile() {
            try {
                const resp = await fetch(SETUP_API, { headers: this.headers() });
                const result = await resp.json();
                if (resp.ok && result.data && result.data.profile) {
                    this.usesDepartments = result.data.profile.usesDepartments !== false;
                    if (result.data.profile.teacherLabel) this.teacherLabel = result.data.profile.teacherLabel;
                }
            } catch (e) {}
        },

        async fetchTeachers() {
            this.loading = true;
            try {
                const resp = await fetch(API, { headers: this.headers() });
                const result = await resp.json();
                if (resp.ok) this.teachers = result.data.teachers || [];
            } catch (e) { console.warn('Failed to load teachers', e); }
            this.loading = false;
        },

        async fetchDepartments() {
            try {
                const resp = await fetch(window.EDUSPHERE_API + '/api/v1/school/departments', { headers: this.headers() });
                const result = await resp.json();
                if (resp.ok) this.departments = result.data.departments || [];
            } catch (e) {}
        },

        async fetchSubjects() {
            try {
                const resp = await fetch(window.EDUSPHERE_API + '/api/v1/school/subjects', { headers: this.headers() });
                const result = await resp.json();
                if (resp.ok) this.subjects = result.data.subjects || [];
            } catch (e) {}
        },

        openCreate() {
            this.editingId = null;
            this.form = { staffId: '', firstName: '', lastName: '', gender: '', email: '', phone: '', department: '', subjects: [], classes: [], qualification: '', status: 'active' };
            this.classesInput = '';
            this.message = '';
            this.showModal = true;
        },

        openEdit(t) {
            this.editingId = t._id;
            this.form = {
                staffId: t.staffId || '', firstName: t.firstName || '', lastName: t.lastName || '',
                gender: t.gender || '', email: t.email || '', phone: t.phone || '',
                department: t.department || '', subjects: t.subjects || [], classes: t.classes || [],
                qualification: t.qualification || '', status: t.status || 'active',
            };
            this.classesInput = (t.classes || []).join(', ');
            this.message = '';
            this.showModal = true;
        },

        async saveTeacher() {
            if (!this.form.firstName.trim() || !this.form.lastName.trim()) { this.showError('First name and last name are required'); return; }
            this.form.classes = this.classesInput.split(',').map(c => c.trim()).filter(Boolean);
            this.saving = true;
            try {
                const isEdit = !!this.editingId;
                const resp = await fetch(isEdit ? `${API}/${this.editingId}` : API, {
                    method: isEdit ? 'PUT' : 'POST',
                    headers: { ...this.headers(), 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.form),
                });
                const result = await resp.json();
                if (resp.ok) {
                    this.showModal = false;
                    this.message = result.message || 'Teacher saved';
                    this.messageType = 'success';
                    await this.fetchTeachers();
                } else {
                    this.showError(result.message || 'Save failed');
                }
            } catch (e) { this.showError('Network error. Please try again.'); }
            this.saving = false;
        },

        async removeTeacher(t) {
            if (!confirm(`Delete teacher "${this.fullName(t)}"? This cannot be undone.`)) return;
            try {
                const resp = await fetch(`${API}/${t._id}`, { method: 'DELETE', headers: this.headers() });
                const result = await resp.json();
                if (resp.ok) {
                    this.message = result.message || 'Teacher deleted';
                    this.messageType = 'success';
                    await this.fetchTeachers();
                } else {
                    this.showError(result.message || 'Delete failed');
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

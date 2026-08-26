@extends('layouts.school')

@section('title', 'Department Management')

@section('content')
<div x-data="departmentsApp()" x-init="init()" class="max-w-7xl mx-auto">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Department Management</h1>
            <p class="text-gray-500 mt-1">Create and manage academic departments for your school.</p>
        </div>
        <button @click="openCreate" class="bg-green-600 text-white px-5 py-2.5 rounded-lg font-semibold hover:bg-green-700 transition shadow-sm inline-flex items-center gap-2">
            <span class="text-lg leading-none">+</span> New Department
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
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Department</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Head</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Description</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    <template x-for="d in departments" :key="d._id">
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-semibold text-gray-900" x-text="d.name"></td>
                            <td class="px-6 py-4 text-sm text-gray-600" x-text="d.head || '—'"></td>
                            <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate" x-text="d.description || '—'"></td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full" :class="d.status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'" x-text="d.status === 'active' ? 'Active' : 'Inactive'"></span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button @click="openEdit(d)" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Edit</button>
                                <button @click="removeDepartment(d)" class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</button>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="loading && departments.length === 0">
                        <td colspan="5" class="px-6 py-10 text-center text-sm text-gray-500">Loading departments...</td>
                    </tr>
                    <tr x-show="!loading && departments.length === 0">
                        <td colspan="5" class="px-6 py-10 text-center text-sm text-gray-500">No departments yet. Click "New Department" to create one.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- ─── Modal ─── --}}
    <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/40" @click="showModal = false"></div>
        <div class="relative bg-white rounded-xl shadow-xl w-full max-w-lg p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-5" x-text="editingId ? 'Edit Department' : 'New Department'"></h2>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Department Name</label>
                    <input type="text" x-model="form.name" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="e.g. Science">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Head of Department</label>
                    <select x-model="form.head" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-white">
                        <option value="">Select teacher</option>
                        <template x-for="t in teachers" :key="t._id">
                            <option :value="fullName(t)" x-text="fullName(t)" x-show="t.status === 'active'"></option>
                        </template>
                    </select>
                    <p class="text-xs text-gray-400 mt-1" x-show="teachers.length === 0">
                        No teachers yet. <a href="{{ route('school.teachers') }}" class="text-blue-600 hover:underline">Add teachers first</a> to assign a department head.
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea x-model="form.description" rows="2" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="Optional"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select x-model="form.status" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-white">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-6">
                <button @click="showModal = false" class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</button>
                <button @click="saveDepartment" :disabled="saving" class="px-5 py-2.5 bg-green-600 text-white rounded-lg text-sm font-semibold hover:bg-green-700 disabled:opacity-50">
                    <span x-text="saving ? 'Saving...' : (editingId ? 'Update Department' : 'Create Department')"></span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function departmentsApp() {
    const API = window.EDUSPHERE_API + '/api/v1/school/departments';

    return {
        departments: [],
        teachers: [],
        loading: false,
        saving: false,
        showModal: false,
        editingId: null,
        message: '',
        messageType: 'success',
        form: { name: '', head: '', description: '', status: 'active' },

        async init() {
            await Promise.all([this.fetchDepartments(), this.fetchTeachers()]);
        },

        headers() {
            return { 'Authorization': 'Bearer ' + (localStorage.getItem('edusphere_token') || '') };
        },

        fullName(t) {
            return [t.firstName, t.lastName].filter(Boolean).join(' ').trim() || '—';
        },

        async fetchTeachers() {
            try {
                const resp = await fetch(window.EDUSPHERE_API + '/api/v1/school/teachers', { headers: this.headers() });
                const result = await resp.json();
                if (resp.ok) this.teachers = result.data.teachers || [];
            } catch (e) {}
        },

        async fetchDepartments() {
            this.loading = true;
            try {
                const resp = await fetch(API, { headers: this.headers() });
                const result = await resp.json();
                if (resp.ok) this.departments = result.data.departments || [];
            } catch (e) { console.warn('Failed to load departments', e); }
            this.loading = false;
        },

        openCreate() {
            this.editingId = null;
            this.form = { name: '', head: '', description: '', status: 'active' };
            this.message = '';
            this.showModal = true;
        },

        openEdit(d) {
            this.editingId = d._id;
            this.form = { name: d.name, head: d.head || '', description: d.description || '', status: d.status || 'active' };
            this.message = '';
            this.showModal = true;
        },

        async saveDepartment() {
            if (!this.form.name.trim()) { this.showError('Department name is required'); return; }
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
                    this.message = result.message || 'Department saved';
                    this.messageType = 'success';
                    await this.fetchDepartments();
                } else {
                    this.showError(result.message || 'Save failed');
                }
            } catch (e) { this.showError('Network error. Please try again.'); }
            this.saving = false;
        },

        async removeDepartment(d) {
            if (!confirm(`Delete department "${d.name}"? This cannot be undone.`)) return;
            try {
                const resp = await fetch(`${API}/${d._id}`, { method: 'DELETE', headers: this.headers() });
                const result = await resp.json();
                if (resp.ok) {
                    this.message = result.message || 'Department deleted';
                    this.messageType = 'success';
                    await this.fetchDepartments();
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

@extends('layouts.school')

@section('title', 'Class Management')

@section('content')
<div x-data="classesApp()" x-init="init()" class="max-w-7xl mx-auto">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900" x-text="profile.classLabel + ' Management'"></h1>
            <p class="text-gray-500 mt-1" x-text="'Create and manage ' + profile.classLabel.toLowerCase() + ' for your school.'"></p>
        </div>
        <button @click="openCreate" class="bg-green-600 text-white px-5 py-2.5 rounded-lg font-semibold hover:bg-green-700 transition shadow-sm inline-flex items-center gap-2">
            <span class="text-lg leading-none">+</span> New <span x-text="profile.classLabel.slice(0, -1)"></span>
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
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Name</th>
                        <th x-show="usesDepartments" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Department</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Class Teacher</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Capacity</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Stream</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    <template x-for="c in classes" :key="c._id">
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-semibold text-gray-900" x-text="c.name"></td>
                            <td x-show="usesDepartments" class="px-6 py-4 text-sm text-gray-600" x-text="c.department || 'None'"></td>
                            <td class="px-6 py-4 text-sm text-gray-600" x-text="c.teacher || '—'"></td>
                            <td class="px-6 py-4 text-sm text-gray-600" x-text="c.capacity || '—'"></td>
                            <td class="px-6 py-4 text-sm text-gray-600" x-text="c.stream || '—'"></td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button @click="openEdit(c)" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Edit</button>
                                <button @click="removeClass(c)" class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</button>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="loading && classes.length === 0">
                        <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500">Loading classes...</td>
                    </tr>
                    <tr x-show="!loading && classes.length === 0">
                        <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500">No classes yet. Create your first class to get started.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- ─── Modal ─── --}}
    <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/40" @click="showModal = false"></div>
        <div class="relative bg-white rounded-xl shadow-xl w-full max-w-lg p-6 max-h-[90vh] overflow-y-auto">
            <h2 class="text-lg font-bold text-gray-900 mb-5" x-text="editingId ? 'Edit ' + profile.classLabel.slice(0, -1) : 'New ' + profile.classLabel.slice(0, -1)"></h2>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1" x-text="profile.classLabel.slice(0, -1) + ' Name'"></label>
                    <input type="text" x-model="form.name" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="e.g. Form One">
                </div>
                <div x-show="usesDepartments">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Department <span class="text-gray-400 font-normal">(optional)</span></label>
                    <select x-model="form.department" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-white">
                        <option value="">None</option>
                        <template x-for="d in departments" :key="d._id">
                            <option :value="d.name" x-text="d.name"></option>
                        </template>
                    </select>
                    <p class="text-xs text-gray-400 mt-1">Lower classes usually have no department; upper classes often do.</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Class Teacher</label>
                    <input type="text" x-model="form.teacher" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="Full name">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Capacity</label>
                        <input type="number" x-model.number="form.capacity" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="e.g. 80">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Stream</label>
                        <input type="text" x-model="form.stream" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="e.g. A / B / Science">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Shift</label>
                        <select x-model="form.shift" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-white">
                            <option value="">None</option>
                            <option value="Morning">Morning</option>
                            <option value="Afternoon">Afternoon</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Classroom</label>
                        <input type="text" x-model="form.classroom" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="e.g. Block A, Room 3">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea x-model="form.description" rows="2" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="Optional"></textarea>
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-6">
                <button @click="showModal = false" class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</button>
                <button @click="saveClass" :disabled="saving" class="px-5 py-2.5 bg-green-600 text-white rounded-lg text-sm font-semibold hover:bg-green-700 disabled:opacity-50">
                    <span x-text="saving ? 'Saving...' : (editingId ? 'Update' : 'Create')"></span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function classesApp() {
    const API = window.EDUSPHERE_API + '/api/v1/school/classes';
    const SETUP_API = window.EDUSPHERE_API + '/api/v1/school/setup';

    const school = JSON.parse(localStorage.getItem('edusphere_school') || '{}');

    return {
        classes: [],
        departments: [],
        profile: { classLabel: 'Classes', classLevels: [], usesDepartments: true },
        usesDepartments: true,
        loading: false,
        saving: false,
        showModal: false,
        editingId: null,
        message: '',
        messageType: 'success',
        form: { name: '', department: '', teacher: '', capacity: 0, stream: '', shift: '', classroom: '', description: '' },

        async init() {
            await this.loadProfile();
            await this.fetchClasses();
            await this.fetchDepartments();
        },

        headers() {
            return { 'Authorization': 'Bearer ' + (localStorage.getItem('edusphere_token') || '') };
        },

        async loadProfile() {
            try {
                const resp = await fetch(SETUP_API, { headers: this.headers() });
                const result = await resp.json();
                if (resp.ok && result.data) {
                    this.profile = Object.assign(this.profile, result.data.profile || {});
                    this.usesDepartments = this.profile.usesDepartments !== false;
                }
            } catch (e) {}
        },

        async fetchClasses() {
            this.loading = true;
            try {
                const resp = await fetch(API, { headers: this.headers() });
                const result = await resp.json();
                if (resp.ok) this.classes = result.data.classes || [];
            } catch (e) { console.warn('Failed to load classes', e); }
            this.loading = false;
        },

        async fetchDepartments() {
            try {
                const resp = await fetch(window.EDUSPHERE_API + '/api/v1/school/departments', { headers: this.headers() });
                const result = await resp.json();
                if (resp.ok) this.departments = result.data.departments || [];
            } catch (e) {}
        },

        openCreate() {
            this.editingId = null;
            this.form = { name: '', department: '', teacher: '', capacity: 0, stream: '', shift: '', classroom: '', description: '' };
            this.message = '';
            this.showModal = true;
        },

        openEdit(c) {
            this.editingId = c._id;
            this.form = {
                name: c.name, department: c.department || '', teacher: c.teacher || '',
                capacity: c.capacity || 0, stream: c.stream || '', shift: c.shift || '',
                classroom: c.classroom || '', description: c.description || '',
            };
            this.message = '';
            this.showModal = true;
        },

        async saveClass() {
            if (!this.form.name.trim()) { this.showError('Class name is required'); return; }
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
                    this.message = result.message || 'Class saved';
                    this.messageType = 'success';
                    await this.fetchClasses();
                } else {
                    this.showError(result.message || 'Save failed');
                }
            } catch (e) { this.showError('Network error. Please try again.'); }
            this.saving = false;
        },

        async removeClass(c) {
            if (!confirm(`Delete class "${c.name}"? This cannot be undone.`)) return;
            try {
                const resp = await fetch(`${API}/${c._id}`, { method: 'DELETE', headers: this.headers() });
                const result = await resp.json();
                if (resp.ok) {
                    this.message = result.message || 'Class deleted';
                    this.messageType = 'success';
                    await this.fetchClasses();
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

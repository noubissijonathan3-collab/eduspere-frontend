@extends('layouts.school')

@section('title', 'Subject Management')

@section('content')
<div x-data="subjectsApp()" x-init="init()" class="max-w-7xl mx-auto">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Subject Management</h1>
            <p class="text-gray-500 mt-1">Create and manage subjects, assign departments and classes.</p>
        </div>
        <button @click="openCreate" class="bg-green-600 text-white px-5 py-2.5 rounded-lg font-semibold hover:bg-green-700 transition shadow-sm inline-flex items-center gap-2">
            <span class="text-lg leading-none">+</span> New Subject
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
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Subject</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Code</th>
                        <th x-show="usesDepartments" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Department</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Coefficient</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Pass Mark</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Classes</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    <template x-for="s in subjects" :key="s._id">
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-semibold text-gray-900">
                                <span x-text="s.name"></span>
                                <span x-show="s.compulsory" class="ml-2 px-2 py-0.5 text-xs rounded-full bg-blue-100 text-blue-700">Compulsory</span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600" x-text="s.code || '—'"></td>
                            <td x-show="usesDepartments" class="px-6 py-4 text-sm text-gray-600" x-text="s.department || '—'"></td>
                            <td class="px-6 py-4 text-sm text-gray-600" x-text="s.category || '—'"></td>
                            <td class="px-6 py-4 text-sm text-gray-600" x-text="s.creditValue || '—'"></td>
                            <td class="px-6 py-4 text-sm text-gray-600" x-text="s.passMark || '—'"></td>
                            <td class="px-6 py-4 text-sm text-gray-500 max-w-xs">
                                <template x-if="s.classes && s.classes.length">
                                    <span x-text="s.classes.join(', ')"></span>
                                </template>
                                <template x-if="!s.classes || !s.classes.length">
                                    <span class="text-gray-400">All</span>
                                </template>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button @click="openEdit(s)" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Edit</button>
                                <button @click="removeSubject(s)" class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</button>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="loading && subjects.length === 0">
                        <td colspan="8" class="px-6 py-10 text-center text-sm text-gray-500">Loading subjects...</td>
                    </tr>
                    <tr x-show="!loading && subjects.length === 0">
                        <td colspan="8" class="px-6 py-10 text-center text-sm text-gray-500">No subjects yet. Create your first subject to get started.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- ─── Modal ─── --}}
    <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/40" @click="showModal = false"></div>
        <div class="relative bg-white rounded-xl shadow-xl w-full max-w-lg p-6 max-h-[90vh] overflow-y-auto">
            <h2 class="text-lg font-bold text-gray-900 mb-5" x-text="editingId ? 'Edit Subject' : 'New Subject'"></h2>
            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Subject Name</label>
                        <input type="text" x-model="form.name" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="e.g. Mathematics">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Code</label>
                        <input type="text" x-model="form.code" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="e.g. MAT">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div x-show="usesDepartments">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                        <select x-model="form.department" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-white">
                            <option value="">None</option>
                            <template x-for="d in departments" :key="d._id">
                                <option :value="d.name" x-text="d.name"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                        <input type="text" x-model="form.category" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="e.g. Core / Sciences">
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Coefficient</label>
                        <input type="number" x-model.number="form.creditValue" min="0" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="1">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pass Mark</label>
                        <input type="number" x-model.number="form.passMark" min="0" max="100" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="40">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Compulsory</label>
                        <select x-model="form.compulsory" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-white">
                            <option value="true">Yes</option>
                            <option value="false">No</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Assigned Classes</label>
                    <div class="flex flex-wrap gap-2 p-3 border border-gray-300 rounded-lg max-h-40 overflow-y-auto">
                        <template x-for="c in classes" :key="c._id">
                            <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-gray-100 text-sm cursor-pointer hover:bg-gray-200">
                                <input type="checkbox" :value="c.name" x-model="form.classes" class="rounded">
                                <span x-text="c.name"></span>
                            </label>
                        </template>
                        <template x-if="classes.length === 0">
                            <span class="text-sm text-gray-400">No classes yet. Leave unchecked to assign to all.</span>
                        </template>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Teachers</label>
                    <input type="text" x-model="teacherInput" @keydown.enter.prevent="addTeacher" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="Type a teacher name and press Enter">
                    <div class="flex flex-wrap gap-2 mt-2">
                        <template x-for="(t, i) in form.teachers" :key="i">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-blue-50 text-blue-700 text-sm">
                                <span x-text="t"></span>
                                <button @click="form.teachers.splice(i, 1)" class="text-blue-400 hover:text-blue-700">&times;</button>
                            </span>
                        </template>
                    </div>
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-6">
                <button @click="showModal = false" class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</button>
                <button @click="saveSubject" :disabled="saving" class="px-5 py-2.5 bg-green-600 text-white rounded-lg text-sm font-semibold hover:bg-green-700 disabled:opacity-50">
                    <span x-text="saving ? 'Saving...' : (editingId ? 'Update Subject' : 'Create Subject')"></span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function subjectsApp() {
    const API = window.EDUSPHERE_API + '/api/v1/school/subjects';
    const SETUP_API = window.EDUSPHERE_API + '/api/v1/school/setup';

    return {
        subjects: [],
        departments: [],
        classes: [],
        usesDepartments: true,
        loading: false,
        saving: false,
        showModal: false,
        editingId: null,
        message: '',
        messageType: 'success',
        teacherInput: '',
        form: { name: '', code: '', department: '', category: '', creditValue: 1, passMark: 40, compulsory: true, classes: [], teachers: [] },

        async init() {
            await this.loadContext();
            await this.fetchSubjects();
        },

        headers() {
            return { 'Authorization': 'Bearer ' + (localStorage.getItem('edusphere_token') || '') };
        },

        async loadContext() {
            try {
                const [setupRes, deptRes, classRes] = await Promise.all([
                    fetch(SETUP_API, { headers: this.headers() }),
                    fetch(window.EDUSPHERE_API + '/api/v1/school/departments', { headers: this.headers() }),
                    fetch(window.EDUSPHERE_API + '/api/v1/school/classes', { headers: this.headers() }),
                ]);
                const setup = await setupRes.json();
                if (setupRes.ok && setup.data && setup.data.profile) {
                    this.usesDepartments = setup.data.profile.usesDepartments !== false;
                }
                const depts = await deptRes.json();
                if (deptRes.ok) this.departments = depts.data.departments || [];
                const cls = await classRes.json();
                if (classRes.ok) this.classes = cls.data.classes || [];
            } catch (e) {}
        },

        async fetchSubjects() {
            this.loading = true;
            try {
                const resp = await fetch(API, { headers: this.headers() });
                const result = await resp.json();
                if (resp.ok) this.subjects = result.data.subjects || [];
            } catch (e) { console.warn('Failed to load subjects', e); }
            this.loading = false;
        },

        openCreate() {
            this.editingId = null;
            this.form = { name: '', code: '', department: '', category: '', creditValue: 1, passMark: 40, compulsory: true, classes: [], teachers: [] };
            this.teacherInput = '';
            this.message = '';
            this.showModal = true;
        },

        openEdit(s) {
            this.editingId = s._id;
            this.form = {
                name: s.name, code: s.code || '', department: s.department || '', category: s.category || '',
                creditValue: s.creditValue || 1, passMark: s.passMark || 40,
                compulsory: s.compulsory !== undefined ? s.compulsory : true,
                classes: s.classes || [], teachers: s.teachers || [],
            };
            this.teacherInput = '';
            this.message = '';
            this.showModal = true;
        },

        addTeacher() {
            const name = this.teacherInput.trim();
            if (name && !this.form.teachers.includes(name)) this.form.teachers.push(name);
            this.teacherInput = '';
        },

        async saveSubject() {
            if (!this.form.name.trim()) { this.showError('Subject name is required'); return; }
            this.saving = true;
            try {
                const isEdit = !!this.editingId;
                const payload = Object.assign({}, this.form, { compulsory: this.form.compulsory === true || this.form.compulsory === 'true' });
                const resp = await fetch(isEdit ? `${API}/${this.editingId}` : API, {
                    method: isEdit ? 'PUT' : 'POST',
                    headers: { ...this.headers(), 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload),
                });
                const result = await resp.json();
                if (resp.ok) {
                    this.showModal = false;
                    this.message = result.message || 'Subject saved';
                    this.messageType = 'success';
                    await this.fetchSubjects();
                } else {
                    this.showError(result.message || 'Save failed');
                }
            } catch (e) { this.showError('Network error. Please try again.'); }
            this.saving = false;
        },

        async removeSubject(s) {
            if (!confirm(`Delete subject "${s.name}"? This cannot be undone.`)) return;
            try {
                const resp = await fetch(`${API}/${s._id}`, { method: 'DELETE', headers: this.headers() });
                const result = await resp.json();
                if (resp.ok) {
                    this.message = result.message || 'Subject deleted';
                    this.messageType = 'success';
                    await this.fetchSubjects();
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

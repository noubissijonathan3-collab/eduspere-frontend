@extends('layouts.school')

@section('title', 'School Configuration')

@section('content')
<div x-data="configApp()" x-init="init()" class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">School Configuration</h1>
            <p class="text-sm text-gray-500 mt-1">Complete each item to activate your school for daily operations.</p>
        </div>
        <div class="text-right">
            <p class="text-2xl font-bold text-green-700" x-text="progress + '%'"></p>
            <p class="text-xs text-gray-500" x-text="completedCount + ' of ' + items.length + ' completed'"></p>
        </div>
    </div>

    <div class="flex flex-col lg:flex-row gap-6 items-start">
        {{-- ─── Item Sidebar ─── --}}
        <div class="w-full lg:w-64 flex-shrink-0 space-y-1 lg:sticky lg:top-0">
            <div class="grid grid-cols-2 lg:grid-cols-1 gap-1">
            <template x-for="(item, i) in items" :key="item.key">
                <a :href="'{{ route('school.configuration') }}/' + item.key"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm cursor-pointer border transition"
                   :class="activeItem === item.key
                        ? 'bg-green-50 border-green-200 text-green-700 font-medium'
                        : item.status === 'completed' ? 'bg-white border-transparent text-gray-700 hover:bg-gray-50' : 'bg-white border-transparent text-gray-500 hover:bg-gray-50'">
                    <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold border flex-shrink-0"
                          :class="item.status === 'completed' ? 'bg-green-500 text-white border-green-500' : activeItem === item.key ? 'bg-green-600 text-white border-green-600' : 'border-gray-300'">
                        <template x-if="item.status === 'completed'">&#10003;</template>
                        <template x-if="item.status !== 'completed'" x-text="i + 1"></template>
                    </span>
                    <span class="truncate" x-text="item.label"></span>
                </a>
            </template>
            </div>

            <div class="mt-4 bg-white rounded-xl border border-gray-200 p-4">
                <div class="w-full bg-gray-200 rounded-full h-2 mb-2">
                    <div class="bg-green-600 h-2 rounded-full transition-all duration-500" :style="`width: ${progress}%`"></div>
                </div>
                <p class="text-lg font-bold text-green-700" x-text="progress + '%'"></p>
                <p class="text-xs text-gray-500">Setup Progress</p>
            </div>
        </div>

        {{-- ─── Item Forms ─── --}}
        <div class="flex-1 min-w-0">
            <div class="bg-white rounded-xl border border-gray-200 p-6 lg:p-8">
                <form @submit.prevent="saveCurrentItem">
                    {{-- 1. SCHOOL PROFILE --}}
                    <div x-show="activeItem === 'schoolProfile'">
                        <h2 class="text-xl font-bold text-gray-900">School Profile</h2>
                        <p class="text-sm text-gray-500 mb-6">Define your school's identity.</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="sm:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">School Logo</label>
                                <div class="flex items-start gap-4">
                                    <div class="w-24 h-24 rounded-lg border-2 border-dashed border-gray-300 bg-gray-50 flex items-center justify-center overflow-hidden shrink-0">
                                        <template x-if="data.schoolProfile.logo">
                                            <img x-bind:src="data.schoolProfile.logo.startsWith('http') ? data.schoolProfile.logo : apiHost + data.schoolProfile.logo" class="w-full h-full object-contain" alt="School logo">
                                        </template>
                                        <template x-if="!data.schoolProfile.logo">
                                            <span class="text-gray-400 text-2xl">+</span>
                                        </template>
                                    </div>
                                    <div class="flex-1">
                                        <input type="file" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" x-on:change="uploadLogo($event)">
                                        <p class="text-xs text-gray-400 mt-1">PNG, JPG or GIF up to 5MB.</p>
                                        <template x-if="uploadingLogo">
                                            <p class="text-xs text-blue-600 mt-1" x-text="uploadMessage"></p>
                                        </template>
                                        <template x-if="!uploadingLogo && uploadMessage">
                                            <p class="text-xs text-green-600 mt-1" x-text="uploadMessage"></p>
                                        </template>
                                    </div>
                                </div>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">School Motto</label>
                                <input type="text" x-model="data.schoolProfile.motto" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="e.g. Knowledge, Discipline and Excellence">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Primary Colour</label>
                                <input type="color" x-model="data.schoolProfile.colours.primary" class="w-full h-10 px-1 border border-gray-300 rounded-lg cursor-pointer">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Secondary Colour</label>
                                <input type="color" x-model="data.schoolProfile.colours.secondary" class="w-full h-10 px-1 border border-gray-300 rounded-lg cursor-pointer">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Website</label>
                                <input type="url" x-model="data.schoolProfile.website" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="https://">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Alternate Phone</label>
                                <input type="tel" x-model="data.schoolProfile.alternatePhone" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Time Zone</label>
                                <select x-model="data.schoolProfile.timezone" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-white">
                                    <option value="UTC">UTC</option>
                                    <option value="Africa/Douala">Africa/Douala (WAT)</option>
                                    <option value="Africa/Lagos">Africa/Lagos (WAT)</option>
                                    <option value="Africa/Nairobi">Africa/Nairobi (EAT)</option>
                                    <option value="Africa/Johannesburg">Africa/Johannesburg (SAST)</option>
                                    <option value="Africa/Cairo">Africa/Cairo (EET)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Language</label>
                                <select x-model="data.schoolProfile.language" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-white">
                                    <option value="en">English</option>
                                    <option value="fr">French</option>
                                    <option value="pt">Portuguese</option>
                                    <option value="ar">Arabic</option>
                                    <option value="sw">Swahili</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Currency</label>
                                <select x-model="data.schoolProfile.currency" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-white">
                                    <option value="XAF">XAF (Central African CFA)</option>
                                    <option value="XOF">XOF (West African CFA)</option>
                                    <option value="NGN">NGN (Nigerian Naira)</option>
                                    <option value="GHS">GHS (Ghanaian Cedi)</option>
                                    <option value="KES">KES (Kenyan Shilling)</option>
                                    <option value="ZAR">ZAR (South African Rand)</option>
                                    <option value="EGP">EGP (Egyptian Pound)</option>
                                    <option value="USD">USD (US Dollar)</option>
                                    <option value="EUR">EUR (Euro)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- 2. ACADEMIC CALENDAR --}}
                    <div x-show="activeItem === 'academicCalendar'">
                        <h2 class="text-xl font-bold text-gray-900">Academic Calendar</h2>
                        <p class="text-sm text-gray-500 mb-6">Define the academic session, terms and sequences.</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Academic Year <span class="text-red-500">*</span></label>
                                <input type="text" x-model="data.academicCalendar.academicYear" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="e.g. 2026/2027">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Structure</label>
                                <select x-model="data.academicCalendar.structure" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-white">
                                    <option value="term">Three-Term System</option>
                                    <option value="semester">Semester System</option>
                                    <option value="annual">Annual System</option>
                                    <option value="custom">Custom Calendar</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Opening Date <span class="text-red-500">*</span></label>
                                <input type="date" x-model="data.academicCalendar.openingDate" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Closing Date <span class="text-red-500">*</span></label>
                                <input type="date" x-model="data.academicCalendar.closingDate" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Number of Terms</label>
                                <input type="number" x-model="data.academicCalendar.numberOfTerms" min="1" max="4" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Working Days</label>
                                <div class="flex flex-wrap gap-2 mt-1">
                                    <template x-for="day in ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday']" :key="day">
                                        <label class="flex items-center gap-1.5 text-sm">
                                            <input type="checkbox" :value="day" x-model="data.academicCalendar.workingDays" class="rounded border-gray-300 text-blue-600">
                                            <span x-text="day.substring(0,3)"></span>
                                        </label>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <h3 class="font-semibold text-gray-900 mb-4">Terms</h3>
                        <template x-for="(term, ti) in data.academicCalendar.terms" :key="ti">
                            <div class="border rounded-xl p-4 mb-4">
                                <div class="flex items-center justify-between mb-3">
                                    <h4 class="font-semibold text-gray-900" x-text="`Term ${ti + 1}`"></h4>
                                    <button type="button" @click="data.academicCalendar.terms.splice(ti, 1)" class="text-sm text-red-500 hover:underline" x-show="data.academicCalendar.terms.length > 1">Remove</button>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                                        <input type="text" x-model="term.name" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="e.g. First Term">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                                        <select x-model="term.status" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-white">
                                            <option value="inactive">Inactive</option>
                                            <option value="active">Active</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Start Date</label>
                                        <input type="date" x-model="term.startDate" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
                                        <input type="date" x-model="term.endDate" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg">
                                    </div>
                                </div>
                            </div>
                        </template>
                        <button type="button" @click="data.academicCalendar.terms.push({name: '', startDate: '', endDate: '', status: 'inactive'})" class="text-blue-600 text-sm font-medium hover:underline">+ Add Term</button>

                        <div class="border-t pt-6 mt-8">
                            <label class="flex items-center gap-2 mb-4">
                                <input type="checkbox" x-model="data.academicCalendar.sequencesEnabled" class="rounded border-gray-300 text-blue-600">
                                <span class="text-sm font-medium text-gray-700">Enable sequences per term</span>
                            </label>
                            <template x-if="data.academicCalendar.sequencesEnabled">
                                <div>
                                    <template x-for="(seqGroup, gi) in data.academicCalendar.sequences" :key="gi">
                                        <div class="border rounded-xl p-4 mb-4">
                                            <h4 class="font-semibold text-gray-900 mb-3" x-text="`Term ${gi + 1}`"></h4>
                                            <template x-for="(seq, si) in seqGroup.items" :key="si">
                                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-2 items-end">
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Sequence Name</label>
                                                        <input type="text" x-model="seq.name" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm" placeholder="e.g. Sequence 1">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium text-gray-700 mb-1">Start</label>
                                                        <input type="date" x-model="seq.startDate" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                                    </div>
                                                    <div class="flex gap-2 items-end">
                                                        <div class="flex-1">
                                                            <label class="block text-xs font-medium text-gray-700 mb-1">End</label>
                                                            <input type="date" x-model="seq.endDate" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                                        </div>
                                                        <button type="button" @click="seqGroup.items.splice(si, 1)" class="text-red-500 text-sm p-2" x-show="seqGroup.items.length > 1">&times;</button>
                                                    </div>
                                                </div>
                                            </template>
                                            <button type="button" @click="seqGroup.items.push({name: '', startDate: '', endDate: ''})" class="text-blue-600 text-sm hover:underline">+ Add Sequence</button>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- 3. ACADEMIC STRUCTURE NOTE --}}
                    <div x-show="activeItem === 'structure'">
                        <h2 class="text-xl font-bold text-gray-900">Academic Structure</h2>
                        <p class="text-sm text-gray-500 mb-6">Departments, classes, subjects and teachers are managed from dedicated management pages.</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                            <a href="{{ route('school.departments') }}" x-show="usesDepartments" class="block border rounded-xl p-6 hover:border-green-500 hover:bg-green-50 transition group">
                                <h3 class="font-semibold text-gray-900 group-hover:text-green-700">Department Management</h3>
                                <p class="text-sm text-gray-500 mt-1">Create, edit and manage departments such as Science and Arts.</p>
                            </a>
                            <a href="{{ route('school.classes') }}" class="block border rounded-xl p-6 hover:border-green-500 hover:bg-green-50 transition group">
                                <h3 class="font-semibold text-gray-900 group-hover:text-green-700" x-text="classLabel + ' Management'">Class Management</h3>
                                <p class="text-sm text-gray-500 mt-1" x-text="'Create, edit and manage ' + classLabel.toLowerCase() + ' and assign departments where applicable.'">Create, edit and manage classes.</p>
                            </a>
                            <a href="{{ route('school.subjects') }}" class="block border rounded-xl p-6 hover:border-green-500 hover:bg-green-50 transition group">
                                <h3 class="font-semibold text-gray-900 group-hover:text-green-700">Subject Management</h3>
                                <p class="text-sm text-gray-500 mt-1">Create subjects and assign them to classes and departments.</p>
                            </a>
                            <a href="{{ route('school.teachers') }}" class="block border rounded-xl p-6 hover:border-green-500 hover:bg-green-50 transition group">
                                <h3 class="font-semibold text-gray-900 group-hover:text-green-700" x-text="teacherLabel + ' Management'">Teacher Management</h3>
                                <p class="text-sm text-gray-500 mt-1" x-text="'Create, edit and manage ' + teacherLabel.toLowerCase() + ' and assign them as department heads.'">Create, edit and manage teachers.</p>
                            </a>
                        </div>
                    </div>

                    {{-- 4. GRADING SYSTEM --}}
                    <div x-show="activeItem === 'gradingSystem'">
                        <h2 class="text-xl font-bold text-gray-900">Grading System</h2>
                        <p class="text-sm text-gray-500 mb-6">Define your school's grading policy.</p>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="border-b">
                                        <th class="text-left py-2 pr-2">Grade</th>
                                        <th class="text-left py-2 pr-2">Min Score</th>
                                        <th class="text-left py-2 pr-2">Max Score</th>
                                        <th class="text-left py-2 pr-2">Grade Point</th>
                                        <th class="text-left py-2 pr-2">Remark</th>
                                        <th class="text-left py-2 pr-2">Promotion</th>
                                        <th class="text-left py-2 pr-2">Colour</th>
                                        <th class="py-2"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(g, gi) in data.gradingSystem" :key="gi">
                                        <tr class="border-b">
                                            <td class="py-2 pr-2"><input type="text" x-model="g.gradeName" class="w-16 px-2 py-1 border border-gray-300 rounded text-sm"></td>
                                            <td class="py-2 pr-2"><input type="number" x-model="g.minScore" class="w-16 px-2 py-1 border border-gray-300 rounded text-sm"></td>
                                            <td class="py-2 pr-2"><input type="number" x-model="g.maxScore" class="w-16 px-2 py-1 border border-gray-300 rounded text-sm"></td>
                                            <td class="py-2 pr-2"><input type="number" step="0.1" x-model="g.gradePoint" class="w-16 px-2 py-1 border border-gray-300 rounded text-sm"></td>
                                            <td class="py-2 pr-2"><input type="text" x-model="g.remark" class="w-24 px-2 py-1 border border-gray-300 rounded text-sm"></td>
                                            <td class="py-2 pr-2">
                                                <select x-model="g.promotionStatus" class="w-20 px-2 py-1 border border-gray-300 rounded text-sm bg-white">
                                                    <option value="">-</option>
                                                    <option value="promote">Promote</option>
                                                    <option value="repeat">Repeat</option>
                                                    <option value="probation">Probation</option>
                                                </select>
                                            </td>
                                            <td class="py-2 pr-2"><input type="color" x-model="g.color" class="w-10 h-8 px-0.5 border border-gray-300 rounded cursor-pointer"></td>
                                            <td class="py-2"><button type="button" @click="data.gradingSystem.splice(gi, 1)" class="text-red-500 text-lg leading-none">&times;</button></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            <button type="button" @click="data.gradingSystem.push({gradeName: '', minScore: 0, maxScore: 100, gradePoint: 0, remark: '', promotionStatus: '', color: '#6b7280'})" class="text-blue-600 text-sm font-medium hover:underline">+ Add Grade</button>
                            <button type="button" @click="loadDefaultGrades()" class="text-blue-600 text-sm font-medium hover:underline ml-4">Load Defaults</button>
                        </div>
                    </div>

                    {{-- 7. REPORT CARD --}}
                    <div x-show="activeItem === 'reportCard'">
                        <h2 class="text-xl font-bold text-gray-900">Report Card Template</h2>
                        <p class="text-sm text-gray-500 mb-6">Customise the appearance and content of student report cards.</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="sm:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Header Text <span class="text-red-500">*</span></label>
                                <input type="text" x-model="data.reportCard.header" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="e.g. STUDENT PROGRESS REPORT">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Logo Position</label>
                                <select x-model="data.reportCard.logoPosition" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-white">
                                    <option value="left">Left</option>
                                    <option value="center">Center</option>
                                    <option value="right">Right</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Subject Arrangement</label>
                                <select x-model="data.reportCard.subjectArrangement" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-white">
                                    <option value="alphabetical">Alphabetical</option>
                                    <option value="departmental">By Department</option>
                                    <option value="custom">Custom Order</option>
                                </select>
                            </div>
                            <div class="flex items-center gap-4">
                                <label class="flex items-center gap-2">
                                    <input type="checkbox" x-model="data.reportCard.sequenceDisplay" class="rounded border-gray-300 text-blue-600">
                                    <span class="text-sm">Show Sequences</span>
                                </label>
                                <label class="flex items-center gap-2">
                                    <input type="checkbox" x-model="data.reportCard.termDisplay" class="rounded border-gray-300 text-blue-600">
                                    <span class="text-sm">Show Term Totals</span>
                                </label>
                            </div>
                            <div class="flex items-center gap-4">
                                <label class="flex items-center gap-2">
                                    <input type="checkbox" x-model="data.reportCard.studentPhoto" class="rounded border-gray-300 text-blue-600">
                                    <span class="text-sm">Student Photo</span>
                                </label>
                                <label class="flex items-center gap-2">
                                    <input type="checkbox" x-model="data.reportCard.rankingDisplay" class="rounded border-gray-300 text-blue-600">
                                    <span class="text-sm">Show Ranking</span>
                                </label>
                            </div>
                            <div class="flex items-center gap-4">
                                <label class="flex items-center gap-2">
                                    <input type="checkbox" x-model="data.reportCard.gradingLegend" class="rounded border-gray-300 text-blue-600">
                                    <span class="text-sm">Grading Legend</span>
                                </label>
                                <label class="flex items-center gap-2">
                                    <input type="checkbox" x-model="data.reportCard.qrCode" class="rounded border-gray-300 text-blue-600">
                                    <span class="text-sm">QR Code Verification</span>
                                </label>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Colour Theme</label>
                                <select x-model="data.reportCard.colorTheme" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-white">
                                    <option value="blue">Blue</option>
                                    <option value="green">Green</option>
                                    <option value="red">Red</option>
                                    <option value="purple">Purple</option>
                                    <option value="orange">Orange</option>
                                    <option value="gray">Gray</option>
                                </select>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Footer Text</label>
                                <input type="text" x-model="data.reportCard.footer" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="e.g. This report is computer-generated.">
                            </div>
                        </div>
                    </div>

                    {{-- 8. FEES --}}
                    <div x-show="activeItem === 'fees'">
                        <h2 class="text-xl font-bold text-gray-900">School Fees</h2>
                        <p class="text-sm text-gray-500 mb-6">Define the fee categories your school charges.</p>
                        <template x-for="(fee, fi) in data.feeCategories" :key="fi">
                            <div class="border rounded-xl p-4 mb-4">
                                <div class="flex items-center justify-between mb-3">
                                    <h3 class="font-semibold text-gray-900" x-text="`Fee ${fi + 1}`"></h3>
                                    <button type="button" @click="data.feeCategories.splice(fi, 1)" class="text-sm text-red-500 hover:underline">Remove</button>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Fee Name <span class="text-red-500">*</span></label>
                                        <input type="text" x-model="fee.name" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg" placeholder="e.g. Tuition Fee">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Amount</label>
                                        <input type="number" x-model="fee.amount" min="0" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Frequency</label>
                                        <select x-model="fee.frequency" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-white">
                                            <option value="annual">Annual</option>
                                            <option value="termly">Termly</option>
                                            <option value="monthly">Monthly</option>
                                            <option value="one_time">One Time</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Applicable Classes</label>
                                        <div class="flex flex-wrap gap-2">
                                            <template x-for="cls in classes" :key="cls.name">
                                                <label class="flex items-center gap-1 text-sm" x-show="cls.name">
                                                    <input type="checkbox" :value="cls.name" x-model="fee.classes" class="rounded border-gray-300 text-blue-600">
                                                    <span x-text="cls.name"></span>
                                                </label>
                                            </template>
                                            <template x-if="classes.length === 0">
                                                <p class="text-sm text-gray-400">No classes configured yet. Add classes from Class Management first.</p>
                                            </template>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                                        <select x-model="fee.status" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-white">
                                            <option value="active">Active</option>
                                            <option value="inactive">Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </template>
                        <button type="button" @click="data.feeCategories.push({name: '', amount: 0, academicYear: data.academicCalendar.academicYear, classes: [], frequency: 'annual', dueDate: '', penaltyRules: '', status: 'active'})" class="text-blue-600 text-sm font-medium hover:underline">+ Add Fee Category</button>
                    </div>

                    {{-- 9. ROLES --}}
                    <div x-show="activeItem === 'roles'">
                        <h2 class="text-xl font-bold text-gray-900">User Roles & Permissions</h2>
                        <p class="text-sm text-gray-500 mb-6">Customise default roles and their permissions.</p>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="border-b">
                                        <th class="text-left py-2 pr-2">Role</th>
                                        <th class="text-left py-2 pr-2">Student Mgmt</th>
                                        <th class="text-left py-2 pr-2">Exam Mgmt</th>
                                        <th class="text-left py-2 pr-2">Attendance</th>
                                        <th class="text-left py-2 pr-2">Finance</th>
                                        <th class="text-left py-2 pr-2">Reports</th>
                                        <th class="text-left py-2 pr-2">Settings</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(role, ri) in data.userRoles" :key="ri">
                                        <tr class="border-b">
                                            <td class="py-2 pr-2 font-medium" x-text="role.role"></td>
                                            <td class="py-2 pr-2"><input type="checkbox" x-model="role.permissions['students']" class="rounded border-gray-300 text-blue-600"></td>
                                            <td class="py-2 pr-2"><input type="checkbox" x-model="role.permissions['examinations']" class="rounded border-gray-300 text-blue-600"></td>
                                            <td class="py-2 pr-2"><input type="checkbox" x-model="role.permissions['attendance']" class="rounded border-gray-300 text-blue-600"></td>
                                            <td class="py-2 pr-2"><input type="checkbox" x-model="role.permissions['finance']" class="rounded border-gray-300 text-blue-600"></td>
                                            <td class="py-2 pr-2"><input type="checkbox" x-model="role.permissions['reports']" class="rounded border-gray-300 text-blue-600"></td>
                                            <td class="py-2 pr-2"><input type="checkbox" x-model="role.permissions['settings']" class="rounded border-gray-300 text-blue-600"></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                        <p class="text-xs text-gray-400 mt-2">Default roles are pre-loaded. You can customise permissions below.</p>
                    </div>

                    {{-- 10. NOTIFICATIONS --}}
                    <div x-show="activeItem === 'notifications'">
                        <h2 class="text-xl font-bold text-gray-900">Notifications</h2>
                        <p class="text-sm text-gray-500 mb-6">Configure notification preferences and channels.</p>
                        <div class="space-y-4">
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-3">Channels</h3>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <label class="flex items-center gap-2 p-3 border rounded-lg">
                                        <input type="checkbox" x-model="data.notifications.channels.email" class="rounded border-gray-300 text-blue-600">
                                        <div><p class="font-medium text-sm">Email</p><p class="text-xs text-gray-400">Send notifications via email</p></div>
                                    </label>
                                    <label class="flex items-center gap-2 p-3 border rounded-lg">
                                        <input type="checkbox" x-model="data.notifications.channels.inSystem" class="rounded border-gray-300 text-blue-600">
                                        <div><p class="font-medium text-sm">In-System</p><p class="text-xs text-gray-400">Display notifications inside the platform</p></div>
                                    </label>
                                    <label class="flex items-center gap-2 p-3 border rounded-lg">
                                        <input type="checkbox" x-model="data.notifications.channels.sms" class="rounded border-gray-300 text-blue-600">
                                        <div><p class="font-medium text-sm">SMS</p><p class="text-xs text-gray-400">Send via text message</p></div>
                                    </label>
                                    <label class="flex items-center gap-2 p-3 border rounded-lg">
                                        <input type="checkbox" x-model="data.notifications.channels.whatsapp" class="rounded border-gray-300 text-blue-600">
                                        <div><p class="font-medium text-sm">WhatsApp</p><p class="text-xs text-gray-400">Send via WhatsApp</p></div>
                                    </label>
                                </div>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-3">Events</h3>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <template x-for="event in ['fee_reminders','attendance_alerts','result_publication','admission_approval','exam_schedules','timetable_updates','password_resets','account_activation','system_announcements']" :key="event">
                                        <label class="flex items-center gap-2 p-2 border rounded-lg">
                                            <input type="checkbox" :value="event" x-model="data.notifications.events[event]" class="rounded border-gray-300 text-blue-600">
                                            <span class="text-sm capitalize" x-text="event.replace(/_/g, ' ')"></span>
                                        </label>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ─── Save Bar ─── --}}
                    <div class="mt-6 border-t pt-6 flex items-center justify-between">
                        <p x-show="savedMessage" class="text-sm text-green-600" x-text="savedMessage"></p>
                        <div class="flex items-center gap-3 ml-auto">
                            <a :href="nextLink" x-show="nextKey" class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-medium">Skip / Next</a>
                            <button type="submit" class="px-8 py-2.5 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition" :disabled="saving">
                                <span x-text="saving ? 'Saving...' : 'Save Item'"></span>
                            </button>
                        </div>
                    </div>
                </form>

                {{-- ─── Validation & Activation ─── --}}
                <div class="mt-8 border-t pt-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-2">System Validation & Activation</h2>
                    <p class="text-sm text-gray-500 mb-4">Once all mandatory items are complete, run validation to activate your school.</p>

                    <div class="space-y-3 mb-5">
                        <template x-for="(check, vi) in validationChecks" :key="vi">
                            <div class="flex items-center justify-between p-3 border rounded-lg" :class="check.valid ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200'">
                                <div class="flex items-center gap-3">
                                    <template x-if="check.valid">
                                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </template>
                                    <template x-if="!check.valid">
                                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </template>
                                    <div>
                                        <p class="text-sm font-medium" :class="check.valid ? 'text-green-800' : 'text-red-800'" x-text="check.label"></p>
                                        <p class="text-xs" :class="check.valid ? 'text-green-600' : 'text-red-600'" x-text="check.valid ? 'Passed' : (check.errors && check.errors[0] || 'Missing configuration')"></p>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="button" @click="runValidation()" class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-medium">Run Validation</button>
                        <template x-if="allChecksPass">
                            <button type="button" @click="activateSchool()" class="px-8 py-3 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition shadow-lg">
                                <span x-text="activating ? 'Activating...' : 'Activate School'"></span>
                            </button>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
function configApp() {
    const API = window.EDUSPHERE_API + '/api/v1/school/setup';

    const pathPart = window.location.pathname.split('/').pop();
    const initialItem = ['schoolProfile','academicCalendar','structure','gradingSystem','reportCard','fees','roles','notifications'].includes(pathPart) ? pathPart : null;

    const school = JSON.parse(localStorage.getItem('edusphere_school') || '{}');
    const user = JSON.parse(localStorage.getItem('edusphere_user') || '{}');

    return {
        items: [
            { key: 'schoolProfile', label: 'School Profile' },
            { key: 'academicCalendar', label: 'Academic Calendar' },
            { key: 'structure', label: 'Academic Structure' },
            { key: 'gradingSystem', label: 'Grading System' },
            { key: 'reportCard', label: 'Report Card' },
            { key: 'fees', label: 'School Fees' },
            { key: 'roles', label: 'Users & Permissions' },
            { key: 'notifications', label: 'Notifications' },
        ],
        activeItem: initialItem || 'schoolProfile',
        school: school,
        user: user,
        usesDepartments: true,
        classLabel: 'Classes',
        teacherLabel: 'Teachers',
        classes: [],
        structureCounts: { departments: 0, subjects: 0 },
        data: {
            schoolProfile: {
                logo: '', motto: school.motto || '',
                colours: { primary: '#2563eb', secondary: '#1e40af' },
                alternatePhone: '', website: '',
                timezone: 'Africa/Douala', language: 'en', currency: 'XAF',
            },
            academicCalendar: {
                academicYear: '', openingDate: '', closingDate: '', numberOfTerms: 3,
                structure: 'term', workingDays: ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                vacationPeriods: [], publicHolidays: [], terms: [], sequencesEnabled: true, sequences: [],
            },
            gradingSystem: [],
            reportCard: {
                header: 'STUDENT PROGRESS REPORT', footer: '', logoPosition: 'left',
                subjectArrangement: 'alphabetical', sequenceDisplay: true, termDisplay: true,
                studentPhoto: true, rankingDisplay: false, gradingLegend: true, qrCode: false,
                colorTheme: 'blue',
            },
            feeCategories: [],
            userRoles: [],
            notifications: { channels: { email: true, inSystem: true, sms: false, whatsapp: false }, events: {} },
        },
        progress: 0,
        validationChecks: [],
        allChecksPass: false,
        saving: false,
        activating: false,
        savedMessage: '',
        uploadingLogo: false,
        uploadMessage: '',

        get apiHost() {
            return API.replace(/\/api.*$/, '');
        },

        get completedCount() {
            return this.items.filter(i => i.status === 'completed').length;
        },
        get nextKey() {
            const idx = this.items.findIndex(i => i.key === this.activeItem);
            return idx >= 0 && idx < this.items.length - 1 ? this.items[idx + 1].key : null;
        },
        get nextLink() {
            return this.nextKey ? '{{ route('school.configuration') }}/' + this.nextKey : null;
        },

        async init() {
            var token = localStorage.getItem('edusphere_token');
            if (!token) { window.location.href = '/login'; return; }
            try {
                var resp = await fetch(API, { headers: { 'Authorization': 'Bearer ' + token } });
                if (resp.ok) {
                    var result = await resp.json();
                    var saved = result.data;
                    if (saved) {
                        this.progress = saved.progress || 0;
                        this.items = this.items.map(function (it) {
                            var found = (saved.items || []).find(function (s) { return s.key === it.key; });
                            return found ? Object.assign(it, { status: found.status }) : it;
                        });
                        var d = saved.data || {};
                        if (d.schoolProfile) Object.assign(this.data.schoolProfile, d.schoolProfile);
                        if (d.academicCalendar) Object.assign(this.data.academicCalendar, d.academicCalendar);
                        if (d.gradingSystem) this.data.gradingSystem = d.gradingSystem;
                        if (d.reportCard) Object.assign(this.data.reportCard, d.reportCard);
                        if (d.feeCategories) this.data.feeCategories = d.feeCategories;
                        if (d.userRoles) this.data.userRoles = d.userRoles;
                        if (d.notifications) Object.assign(this.data.notifications, d.notifications);
                        if (d.classes) this.classes = d.classes;
                        if (d.subjects) this.structureCounts.subjects = d.subjects.length;
                        if (d.departments) this.structureCounts.departments = d.departments.length;
                        if (saved.profile) {
                            if (typeof saved.profile.usesDepartments === 'boolean') this.usesDepartments = saved.profile.usesDepartments;
                            if (saved.profile.classLabel) this.classLabel = saved.profile.classLabel;
                            if (saved.profile.teacherLabel) this.teacherLabel = saved.profile.teacherLabel;
                        }
                        localStorage.setItem('edusphere_setup', JSON.stringify(this.data));
                    }
                }
            } catch (e) {
                console.warn('Could not load configuration', e);
            }
            this.fetchClasses();
            this.fetchStructureCounts();
            this.loadDefaultTerms();
            this.loadDefaultSequences();
            this.loadDefaultGrades();
            this.loadDefaultFees();
            this.loadDefaultRoles();
            this.loadDefaultNotifications();
            this.runValidation();
        },

        async fetchClasses() {
            try {
                var token = localStorage.getItem('edusphere_token');
                var resp = await fetch(window.EDUSPHERE_API + '/api/v1/school/classes', { headers: { 'Authorization': 'Bearer ' + token } });
                var result = await resp.json();
                if (resp.ok) this.classes = result.data.classes || [];
                this.runValidation();
            } catch (e) {
                console.warn('Could not load classes', e);
            }
        },

        async fetchStructureCounts() {
            var token = localStorage.getItem('edusphere_token');
            var base = window.EDUSPHERE_API;
            try {
                var [subRes, depRes] = await Promise.all([
                    fetch(base + '/api/v1/school/subjects', { headers: { 'Authorization': 'Bearer ' + token } }),
                    fetch(base + '/api/v1/school/departments', { headers: { 'Authorization': 'Bearer ' + token } }),
                ]);
                var sub = await subRes.json();
                var dep = await depRes.json();
                this.structureCounts.subjects = (sub.data && sub.data.subjects || []).length;
                this.structureCounts.departments = (dep.data && dep.data.departments || []).length;
                this.runValidation();
            } catch (e) {
                console.warn('Could not load structure counts', e);
            }
        },

        loadDefaultTerms() {
            if (this.data.academicCalendar.terms.length === 0) {
                this.data.academicCalendar.terms = [
                    { name: 'First Term', startDate: '', endDate: '', status: 'active' },
                    { name: 'Second Term', startDate: '', endDate: '', status: 'inactive' },
                    { name: 'Third Term', startDate: '', endDate: '', status: 'inactive' },
                ];
            }
        },
        loadDefaultSequences() {
            if (this.data.academicCalendar.sequences.length === 0) {
                this.data.academicCalendar.sequences = [
                    { termIndex: 0, items: [{ name: 'Sequence 1', startDate: '', endDate: '' }, { name: 'Sequence 2', startDate: '', endDate: '' }] },
                    { termIndex: 1, items: [{ name: 'Sequence 1', startDate: '', endDate: '' }, { name: 'Sequence 2', startDate: '', endDate: '' }] },
                    { termIndex: 2, items: [{ name: 'Sequence 1', startDate: '', endDate: '' }, { name: 'Sequence 2', startDate: '', endDate: '' }] },
                ];
            }
        },
        loadDefaultGrades() {
            if (this.data.gradingSystem.length === 0) {
                this.data.gradingSystem = [
                    { gradeName: 'A', minScore: 80, maxScore: 100, gradePoint: 4.0, remark: 'Excellent', promotionStatus: 'promote', color: '#16a34a' },
                    { gradeName: 'B', minScore: 70, maxScore: 79, gradePoint: 3.5, remark: 'Very Good', promotionStatus: 'promote', color: '#22c55e' },
                    { gradeName: 'C', minScore: 60, maxScore: 69, gradePoint: 3.0, remark: 'Good', promotionStatus: 'promote', color: '#eab308' },
                    { gradeName: 'D', minScore: 50, maxScore: 59, gradePoint: 2.0, remark: 'Fair', promotionStatus: 'promote', color: '#f97316' },
                    { gradeName: 'E', minScore: 40, maxScore: 49, gradePoint: 1.0, remark: 'Pass', promotionStatus: 'probation', color: '#ef4444' },
                    { gradeName: 'F', minScore: 0, maxScore: 39, gradePoint: 0.0, remark: 'Fail', promotionStatus: 'repeat', color: '#dc2626' },
                ];
            }
        },
        loadDefaultFees() {
            if (this.data.feeCategories.length === 0) {
                this.data.feeCategories = [
                    { name: 'Tuition Fee', amount: 0, academicYear: this.data.academicCalendar.academicYear, classes: [], frequency: 'termly', dueDate: '', penaltyRules: '', status: 'active' },
                    { name: 'Registration Fee', amount: 0, academicYear: this.data.academicCalendar.academicYear, classes: [], frequency: 'annual', dueDate: '', penaltyRules: '', status: 'active' },
                    { name: 'Examination Fee', amount: 0, academicYear: this.data.academicCalendar.academicYear, classes: [], frequency: 'termly', dueDate: '', penaltyRules: '', status: 'active' },
                    { name: 'PTA Fee', amount: 0, academicYear: this.data.academicCalendar.academicYear, classes: [], frequency: 'termly', dueDate: '', penaltyRules: '', status: 'active' },
                    { name: 'ICT Fee', amount: 0, academicYear: this.data.academicCalendar.academicYear, classes: [], frequency: 'termly', dueDate: '', penaltyRules: '', status: 'active' },
                    { name: 'Sports Fee', amount: 0, academicYear: this.data.academicCalendar.academicYear, classes: [], frequency: 'annual', dueDate: '', penaltyRules: '', status: 'active' },
                ];
            }
        },
        loadDefaultRoles() {
            if (this.data.userRoles.length === 0) {
                this.data.userRoles = [
                    { role: 'School Admin', permissions: { students: true, examinations: true, attendance: true, finance: true, reports: true, settings: true } },
                    { role: 'Principal', permissions: { students: true, examinations: true, attendance: true, finance: true, reports: true, settings: false } },
                    { role: 'Vice Principal', permissions: { students: true, examinations: true, attendance: true, finance: false, reports: true, settings: false } },
                    { role: 'Registrar', permissions: { students: true, examinations: false, attendance: false, finance: false, reports: true, settings: false } },
                    { role: 'Accountant', permissions: { students: false, examinations: false, attendance: false, finance: true, reports: true, settings: false } },
                    { role: 'Teacher', permissions: { students: true, examinations: true, attendance: true, finance: false, reports: false, settings: false } },
                    { role: 'Head of Department', permissions: { students: true, examinations: true, attendance: true, finance: false, reports: true, settings: false } },
                    { role: 'Receptionist', permissions: { students: true, examinations: false, attendance: true, finance: false, reports: false, settings: false } },
                ];
            }
        },
        loadDefaultNotifications() {
            if (Object.keys(this.data.notifications.events).length === 0) {
                ['fee_reminders','attendance_alerts','result_publication','admission_approval','exam_schedules','timetable_updates','password_resets','account_activation','system_announcements']
                    .forEach(e => { this.data.notifications.events[e] = true; });
            }
        },

        async saveCurrentItem() {
            this.saving = true;
            this.savedMessage = '';
            if (this.activeItem === 'structure') {
                this.savedMessage = 'Departments, classes and subjects are managed from their dedicated pages.';
                this.saving = false;
                return;
            }
            try {
                const fieldMap = {
                    schoolProfile: this.data.schoolProfile,
                    academicCalendar: this.data.academicCalendar,
                    gradingSystem: this.data.gradingSystem,
                    reportCard: this.data.reportCard,
                    fees: this.data.feeCategories,
                    roles: this.data.userRoles,
                    notifications: this.data.notifications,
                };
                const resp = await fetch(`${API}/items/${this.activeItem}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': 'Bearer ' + (localStorage.getItem('edusphere_token') || ''),
                    },
                    body: JSON.stringify(fieldMap[this.activeItem]),
                });
                if (resp.ok) {
                    const result = await resp.json();
                    this.savedMessage = 'Item saved at ' + new Date().toLocaleTimeString();
                    if (result.data) {
                        this.progress = result.data.progress || this.progress;
                        this.items = this.items.map(function (it) {
                            var found = (result.data.items || []).find(function (s) { return s.key === it.key; });
                            return found ? Object.assign(it, { status: found.status }) : it;
                        });
                        localStorage.setItem('edusphere_setup', JSON.stringify(result.data.data || {}));
                        var s = JSON.parse(localStorage.getItem('edusphere_school') || '{}');
                        s.setupProgress = this.progress;
                        localStorage.setItem('edusphere_school', JSON.stringify(s));
                    }
                    this.runValidation();
                }
            } catch (e) {
                this.savedMessage = '';
                console.warn('Save failed', e);
            }
            this.saving = false;
        },

        async uploadLogo(e) {
            const file = e.target.files && e.target.files[0];
            if (!file) return;
            if (!file.type.startsWith('image/')) {
                this.uploadMessage = 'Please choose an image file.';
                return;
            }
            this.uploadingLogo = true;
            this.uploadMessage = 'Uploading...';
            try {
                const formData = new FormData();
                formData.append('logo', file);
                const resp = await fetch(`${API}/upload/logo`, {
                    method: 'POST',
                    headers: { 'Authorization': 'Bearer ' + (localStorage.getItem('edusphere_token') || '') },
                    body: formData,
                });
                const result = await resp.json();
                if (resp.ok && result.data) {
                    this.data.schoolProfile.logo = result.data.logo;
                    this.uploadMessage = 'Logo uploaded successfully.';
                    if (result.data.setup && result.data.setup.data) {
                        localStorage.setItem('edusphere_setup', JSON.stringify(result.data.setup.data));
                    }
                } else {
                    this.uploadMessage = result.message || 'Upload failed. Please try again.';
                }
            } catch (err) {
                this.uploadMessage = 'Upload failed. Please try again.';
            }
            this.uploadingLogo = false;
        },

        runValidation() {
            this.validationChecks = [
                { label: 'School Profile', valid: this.hasProfile() },
                { label: 'Academic Calendar', valid: !!(this.data.academicCalendar.academicYear && this.data.academicCalendar.openingDate && this.data.academicCalendar.closingDate && this.data.academicCalendar.terms.length > 0) },
                { label: 'Academic Structure', valid: this.classes.length > 0 && this.structureCounts.subjects > 0 && (!this.usesDepartments || this.structureCounts.departments > 0) },
                { label: 'Grading System', valid: this.data.gradingSystem.length > 0 },
                { label: 'Report Card', valid: !!this.data.reportCard.header },
                { label: 'School Fees', valid: this.data.feeCategories.length > 0 },
                { label: 'Users & Permissions', valid: this.data.userRoles.length > 0 },
                { label: 'Notifications', valid: Object.keys(this.data.notifications.events).length > 0 },
            ];
            this.allChecksPass = this.validationChecks.every(c => c.valid);
        },
        hasProfile() {
            var p = this.data.schoolProfile;
            return !!(p.logo || p.motto || p.website || p.alternatePhone);
        },

        async activateSchool() {
            this.activating = true;
            try {
                const resp = await fetch(`${API}/complete`, {
                    method: 'POST',
                    headers: { 'Authorization': 'Bearer ' + (localStorage.getItem('edusphere_token') || '') },
                });
                if (resp.ok) {
                    var s = JSON.parse(localStorage.getItem('edusphere_school') || '{}');
                    s.setupCompleted = true;
                    s.setupProgress = 100;
                    s.status = 'operational';
                    localStorage.setItem('edusphere_school', JSON.stringify(s));
                    window.location.href = '/dashboard';
                } else {
                    const err = await resp.json();
                    this.runValidation();
                }
            } catch (e) {
                console.warn('Activation failed', e);
            }
            this.activating = false;
        },
    };
}
</script>
@endsection

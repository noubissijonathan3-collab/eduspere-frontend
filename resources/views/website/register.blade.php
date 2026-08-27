@extends('layouts.website')

@section('title', 'Register Your School - EduSphere')

@section('content')
<section class="bg-gradient-to-br from-blue-600 to-indigo-800 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-3xl sm:text-4xl font-bold text-white">Register Your School</h1>
        <p class="mt-3 text-lg text-blue-100">Complete the steps below to begin your journey.</p>
    </div>
</section>

<section class="py-12 bg-gray-50 min-h-[600px]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div id="registration-app" x-data="registrationWizard()">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8 lg:p-10">
                <div class="mb-2 flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-500" x-text="stepLabel"></span>
                    <span class="text-sm text-gray-400" x-text="`Step ${currentStep} of 4`"></span>
                </div>

                <div class="w-full bg-gray-200 rounded-full h-2.5 mb-6">
                    <div class="bg-blue-600 h-2.5 rounded-full transition-all duration-500" :style="`width: ${(currentStep / 4) * 100}%`"></div>
                </div>

                <div class="flex items-center justify-between mb-8">
                    <template x-for="(s, i) in steps" :key="i">
                        <div class="flex flex-col items-center" style="width: 25%">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold transition-all duration-300 text-white"
                                 :class="s.status === 'completed' ? 'bg-green-500' : s.status === 'active' ? 'bg-blue-600 ring-4 ring-blue-100' : 'bg-gray-300'">
                                <template x-if="s.status === 'completed'">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                </template>
                                <template x-if="s.status !== 'completed'" x-text="i + 1"></template>
                            </div>
                            <span class="text-xs mt-1.5 text-center font-medium" :class="s.status === 'active' ? 'text-blue-600' : s.status === 'completed' ? 'text-green-600' : 'text-gray-400'" x-text="s.label"></span>
                        </div>
                    </template>
                </div>

                <div class="min-h-[400px]">
                    <form @submit.prevent="submitStep">
                        <div x-show="currentStep === 1" class="space-y-6">
                            <h2 class="text-xl font-bold text-gray-900">School Information</h2>
                            <p class="text-sm text-gray-500">Tell us about your institution. This information forms your school's permanent profile.</p>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">School Name <span class="text-red-500">*</span></label>
                                <input type="text" x-model="form.schoolInfo.name" @input="validateField('schoolInfo.name', $event.target.value)" class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" :class="errors['schoolInfo.name'] ? 'border-red-400' : 'border-gray-300'" placeholder="e.g. Government Bilingual High School Bonaberi">
                                <p class="text-xs text-red-500 mt-1" x-show="errors['schoolInfo.name']" x-text="errors['schoolInfo.name']"></p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">School Type <span class="text-red-500">*</span></label>
                                <select x-model="form.schoolInfo.type" @change="validateField('schoolInfo.type', $event.target.value)" class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-white" :class="errors['schoolInfo.type'] ? 'border-red-400' : 'border-gray-300'">
                                    <option value="">Select school type</option>
                                    <template x-for="t in schoolTypes" :key="t.value">
                                        <option :value="t.value" x-text="t.label"></option>
                                    </template>
                                </select>
                                <p class="text-xs text-red-500 mt-1" x-show="errors['schoolInfo.type']" x-text="errors['schoolInfo.type']"></p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Ownership <span class="text-red-500">*</span></label>
                                    <select x-model="form.schoolInfo.ownership" @change="validateField('schoolInfo.ownership', $event.target.value)" class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-white" :class="errors['schoolInfo.ownership'] ? 'border-red-400' : 'border-gray-300'">
                                        <option value="">Select ownership</option>
                                        <option value="government">Government</option>
                                        <option value="private">Private</option>
                                        <option value="mission">Mission</option>
                                        <option value="community">Community</option>
                                        <option value="international">International</option>
                                        <option value="ngo">NGO</option>
                                        <option value="other">Other</option>
                                    </select>
                                    <p class="text-xs text-red-500 mt-1" x-show="errors['schoolInfo.ownership']" x-text="errors['schoolInfo.ownership']"></p>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">School Motto <span class="text-gray-400 text-xs">(optional)</span></label>
                                <input type="text" x-model="form.schoolInfo.motto" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" placeholder="e.g. Knowledge, Discipline and Excellence">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">School Email <span class="text-red-500">*</span></label>
                                    <input type="email" x-model="form.schoolInfo.email" @input="validateField('schoolInfo.email', $event.target.value)" class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" :class="errors['schoolInfo.email'] ? 'border-red-400' : 'border-gray-300'" placeholder="school@example.com">
                                    <p class="text-xs text-red-500 mt-1" x-show="errors['schoolInfo.email']" x-text="errors['schoolInfo.email']"></p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number <span class="text-red-500">*</span></label>
                                    <input type="tel" x-model="form.schoolInfo.phone" @input="validateField('schoolInfo.phone', $event.target.value)" class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" :class="errors['schoolInfo.phone'] ? 'border-red-400' : 'border-gray-300'" placeholder="+237 XXX XXX XXX">
                                    <p class="text-xs text-red-500 mt-1" x-show="errors['schoolInfo.phone']" x-text="errors['schoolInfo.phone']"></p>
                                </div>
                            </div>

                        </div>

                        <div x-show="currentStep === 2" class="space-y-6">
                            <h2 class="text-xl font-bold text-gray-900">School Location</h2>
                            <p class="text-sm text-gray-500">Where is your institution located? This helps us tailor academic templates and reporting.</p>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Country <span class="text-red-500">*</span></label>
                                    <select x-model="form.location.country" @change="onCountryChange" class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-white" :class="errors['location.country'] ? 'border-red-400' : 'border-gray-300'">
                                        <option value="">Select country</option>
                                        <option value="Cameroon">Cameroon</option>
                                        <option value="Nigeria">Nigeria</option>
                                        <option value="Ghana">Ghana</option>
                                        <option value="Kenya">Kenya</option>
                                        <option value="South Africa">South Africa</option>
                                        <option value="Other">Other</option>
                                    </select>
                                    <p class="text-xs text-red-500 mt-1" x-show="errors['location.country']" x-text="errors['location.country']"></p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Region / State <span class="text-red-500">*</span></label>
                                    <select x-model="form.location.region" @change="onRegionChange" class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-white" :class="errors['location.region'] ? 'border-red-400' : 'border-gray-300'">
                                        <option value="">Select region</option>
                                        <template x-for="r in regions" :key="r">
                                            <option :value="r" x-text="r"></option>
                                        </template>
                                    </select>
                                    <p class="text-xs text-red-500 mt-1" x-show="errors['location.region']" x-text="errors['location.region']"></p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Division <span class="text-gray-400 text-xs">(optional)</span></label>
                                    <select x-model="form.location.division" @change="form.location.subdivision = ''" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-white">
                                        <option value="">Select division</option>
                                        <template x-for="d in divisions" :key="d">
                                            <option :value="d" x-text="d"></option>
                                        </template>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Subdivision <span class="text-gray-400 text-xs">(optional)</span></label>
                                    <select x-model="form.location.subdivision" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-white">
                                        <option value="">Select subdivision</option>
                                        <template x-for="s in subdivisions" :key="s">
                                            <option :value="s" x-text="s"></option>
                                        </template>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">City / Municipality <span class="text-red-500">*</span></label>
                                <input type="text" x-model="form.location.city" @input="validateField('location.city', $event.target.value)" class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" :class="errors['location.city'] ? 'border-red-400' : 'border-gray-300'" placeholder="e.g. Yaoundé">
                                <p class="text-xs text-red-500 mt-1" x-show="errors['location.city']" x-text="errors['location.city']"></p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Street Address <span class="text-red-500">*</span></label>
                                <input type="text" x-model="form.location.streetAddress" @input="validateField('location.streetAddress', $event.target.value)" class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" :class="errors['location.streetAddress'] ? 'border-red-400' : 'border-gray-300'" placeholder="Street name, building number, landmark">
                                <p class="text-xs text-red-500 mt-1" x-show="errors['location.streetAddress']" x-text="errors['location.streetAddress']"></p>
                            </div>

                        </div>

                        <div x-show="currentStep === 3" class="space-y-6">
                            <h2 class="text-xl font-bold text-gray-900">Administrator Account</h2>
                            <p class="text-sm text-gray-500">Create the primary administrator who will manage your school workspace.</p>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">First Name <span class="text-red-500">*</span></label>
                                    <input type="text" x-model="form.adminAccount.firstName" @input="validateField('adminAccount.firstName', $event.target.value)" class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" :class="errors['adminAccount.firstName'] ? 'border-red-400' : 'border-gray-300'" placeholder="First name">
                                    <p class="text-xs text-red-500 mt-1" x-show="errors['adminAccount.firstName']" x-text="errors['adminAccount.firstName']"></p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Last Name <span class="text-red-500">*</span></label>
                                    <input type="text" x-model="form.adminAccount.lastName" @input="validateField('adminAccount.lastName', $event.target.value)" class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" :class="errors['adminAccount.lastName'] ? 'border-red-400' : 'border-gray-300'" placeholder="Last name">
                                    <p class="text-xs text-red-500 mt-1" x-show="errors['adminAccount.lastName']" x-text="errors['adminAccount.lastName']"></p>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Position / Title <span class="text-gray-400 text-xs">(optional)</span></label>
                                <select x-model="form.adminAccount.position" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-white">
                                    <option value="">Select position</option>
                                    <option value="Principal">Principal</option>
                                    <option value="ICT Administrator">ICT Administrator</option>
                                    <option value="Director">Director</option>
                                    <option value="School Proprietor">School Proprietor</option>
                                    <option value="Administrative Officer">Administrative Officer</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number <span class="text-red-500">*</span></label>
                                    <input type="tel" x-model="form.adminAccount.phone" @input="validateField('adminAccount.phone', $event.target.value)" class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" :class="errors['adminAccount.phone'] ? 'border-red-400' : 'border-gray-300'" placeholder="+237 XXX XXX XXX">
                                    <p class="text-xs text-red-500 mt-1" x-show="errors['adminAccount.phone']" x-text="errors['adminAccount.phone']"></p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address <span class="text-red-500">*</span></label>
                                    <input type="email" x-model="form.adminAccount.email" @input="validateField('adminAccount.email', $event.target.value)" class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" :class="errors['adminAccount.email'] ? 'border-red-400' : 'border-gray-300'" placeholder="admin@example.com">
                                    <p class="text-xs text-red-500 mt-1" x-show="errors['adminAccount.email']" x-text="errors['adminAccount.email']"></p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Password <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <input :type="showPassword ? 'text' : 'password'" x-model="form.adminAccount.password" @input="validatePassword" class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition pr-10" :class="errors['adminAccount.password'] ? 'border-red-400' : 'border-gray-300'" placeholder="Min. 8 characters">
                                        <button type="button" @click="showPassword = !showPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        </button>
                                    </div>
                                    <div class="mt-2 space-y-1">
                                        <div class="flex items-center space-x-2">
                                            <div class="flex-1 h-1.5 rounded-full" :class="passwordStrength.color" :style="`width: ${passwordStrength.percent}%`"></div>
                                            <span class="text-xs font-medium" :class="passwordStrength.textColor" x-text="passwordStrength.label"></span>
                                        </div>
                                        <ul class="text-xs space-y-0.5 text-gray-500">
                                            <li :class="passwordChecks.minLength ? 'text-green-600' : ''"><template x-if="passwordChecks.minLength">✓ </template><template x-if="!passwordChecks.minLength">○ </template>At least 8 characters</li>
                                            <li :class="passwordChecks.uppercase ? 'text-green-600' : ''"><template x-if="passwordChecks.uppercase">✓ </template><template x-if="!passwordChecks.uppercase">○ </template>Uppercase letter</li>
                                            <li :class="passwordChecks.lowercase ? 'text-green-600' : ''"><template x-if="passwordChecks.lowercase">✓ </template><template x-if="!passwordChecks.lowercase">○ </template>Lowercase letter</li>
                                            <li :class="passwordChecks.number ? 'text-green-600' : ''"><template x-if="passwordChecks.number">✓ </template><template x-if="!passwordChecks.number">○ </template>Number</li>
                                            <li :class="passwordChecks.special ? 'text-green-600' : ''"><template x-if="passwordChecks.special">✓ </template><template x-if="!passwordChecks.special">○ </template>Special character</li>
                                        </ul>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password <span class="text-red-500">*</span></label>
                                    <input :type="showPassword ? 'text' : 'password'" x-model="form.adminAccount.confirmPassword" @input="validateField('adminAccount.confirmPassword', $event.target.value)" class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" :class="errors['adminAccount.confirmPassword'] ? 'border-red-400' : 'border-gray-300'" placeholder="Confirm password">
                                    <p class="text-xs text-red-500 mt-1" x-show="errors['adminAccount.confirmPassword']" x-text="errors['adminAccount.confirmPassword']"></p>
                                </div>
                            </div>
                        </div>

                        <div x-show="currentStep === 4" class="space-y-6">
                            <h2 class="text-xl font-bold text-gray-900">Review & Confirm</h2>
                            <p class="text-sm text-gray-500">Please review all information before submitting your application.</p>

                            <div class="space-y-4">
                                <div class="border rounded-xl p-4">
                                    <div class="flex items-center justify-between mb-3">
                                        <h3 class="font-semibold text-gray-900">School Information</h3>
                                        <button type="button" @click="goToStep(1)" class="text-sm text-blue-600 hover:underline">Edit</button>
                                    </div>
                                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-sm">
                                        <div><dt class="text-gray-500">Name</dt><dd class="font-medium" x-text="form.schoolInfo.name"></dd></div>
                                        <div><dt class="text-gray-500">Type</dt><dd class="font-medium" x-text="schoolTypes.find(t => t.value === form.schoolInfo.type)?.label || form.schoolInfo.type"></dd></div>
                                        <div><dt class="text-gray-500">Ownership</dt><dd class="font-medium capitalize" x-text="form.schoolInfo.ownership"></dd></div>
                                        <div><dt class="text-gray-500">Email</dt><dd class="font-medium" x-text="form.schoolInfo.email"></dd></div>
                                        <div><dt class="text-gray-500">Phone</dt><dd class="font-medium" x-text="form.schoolInfo.phone"></dd></div>
                                        <div x-show="form.schoolInfo.motto"><dt class="text-gray-500">Motto</dt><dd class="font-medium" x-text="form.schoolInfo.motto"></dd></div>
                                    </dl>
                                </div>

                                <div class="border rounded-xl p-4">
                                    <div class="flex items-center justify-between mb-3">
                                        <h3 class="font-semibold text-gray-900">Location</h3>
                                        <button type="button" @click="goToStep(2)" class="text-sm text-blue-600 hover:underline">Edit</button>
                                    </div>
                                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-sm">
                                        <div x-show="form.location.country"><dt class="text-gray-500">Country</dt><dd class="font-medium" x-text="form.location.country"></dd></div>
                                        <div x-show="form.location.region"><dt class="text-gray-500">Region</dt><dd class="font-medium" x-text="form.location.region"></dd></div>
                                        <div x-show="form.location.division"><dt class="text-gray-500">Division</dt><dd class="font-medium" x-text="form.location.division"></dd></div>
                                        <div x-show="form.location.subdivision"><dt class="text-gray-500">Subdivision</dt><dd class="font-medium" x-text="form.location.subdivision"></dd></div>
                                        <div x-show="form.location.city"><dt class="text-gray-500">City</dt><dd class="font-medium" x-text="form.location.city"></dd></div>
                                        <div x-show="form.location.streetAddress"><dt class="text-gray-500">Address</dt><dd class="font-medium" x-text="form.location.streetAddress"></dd></div>
                                    </dl>
                                </div>

                                <div class="border rounded-xl p-4">
                                    <div class="flex items-center justify-between mb-3">
                                        <h3 class="font-semibold text-gray-900">Administrator</h3>
                                        <button type="button" @click="goToStep(3)" class="text-sm text-blue-600 hover:underline">Edit</button>
                                    </div>
                                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-sm">
                                        <div><dt class="text-gray-500">Name</dt><dd class="font-medium" x-text="form.adminAccount.firstName + ' ' + form.adminAccount.lastName"></dd></div>
                                        <div x-show="form.adminAccount.position"><dt class="text-gray-500">Position</dt><dd class="font-medium" x-text="form.adminAccount.position"></dd></div>
                                        <div><dt class="text-gray-500">Email</dt><dd class="font-medium" x-text="form.adminAccount.email"></dd></div>
                                        <div><dt class="text-gray-500">Phone</dt><dd class="font-medium" x-text="form.adminAccount.phone"></dd></div>
                                    </dl>
                                </div>

                            </div>

                            <div class="border-t pt-6 space-y-4">
                                <h3 class="font-semibold text-gray-900">Legal Agreements</h3>
                                <label class="flex items-start space-x-3">
                                    <input type="checkbox" x-model="legal.termsAccepted" class="mt-1 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                    <span class="text-sm text-gray-600">I accept the <a href="#" class="text-blue-600 hover:underline">Terms and Conditions</a> <span class="text-red-500">*</span></span>
                                </label>
                                <label class="flex items-start space-x-3">
                                    <input type="checkbox" x-model="legal.privacyAccepted" class="mt-1 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                    <span class="text-sm text-gray-600">I accept the <a href="#" class="text-blue-600 hover:underline">Privacy Policy</a> <span class="text-red-500">*</span></span>
                                </label>
                                <label class="flex items-start space-x-3">
                                    <input type="checkbox" x-model="legal.dataProcessingAccepted" class="mt-1 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                    <span class="text-sm text-gray-600">I accept the <a href="#" class="text-blue-600 hover:underline">Data Processing Agreement</a></span>
                                </label>
                            </div>

                            <div x-show="submitError" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm" x-text="submitError"></div>
                        </div>
                    </form>
                </div>

                <div class="mt-8 pt-6 border-t border-gray-100 flex items-center justify-between">
                    <div>
                        <button type="button" @click="prevStep" x-show="currentStep > 1" class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-medium">Previous</button>
                        <span class="text-xs text-gray-400 ml-4" x-show="lastSaved" x-text="'Auto-saved: ' + lastSaved"></span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <button type="button" @click="cancelRegistration" class="text-sm text-gray-500 hover:text-gray-700 transition">Cancel</button>
                        <button type="button" @click="currentStep === 4 ? submitRegistration() : nextStep()"
                                class="px-8 py-2.5 rounded-lg font-semibold transition"
                                :class="currentStep === 4
                                    ? (legal.termsAccepted && legal.privacyAccepted ? 'bg-green-600 text-white hover:bg-green-700' : 'bg-gray-300 text-gray-500 cursor-not-allowed')
                                    : 'bg-blue-600 text-white hover:bg-blue-700'"
                                :disabled="currentStep === 4 && (!legal.termsAccepted || !legal.privacyAccepted)">
                            <span x-show="currentStep === 4" x-text="submitting ? 'Submitting...' : 'Submit Application'"></span>
                            <span x-show="currentStep !== 4">Next</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
    function registrationWizard() {
        const API_BASE = window.EDUSPHERE_API + '/api/v1/registration';

        let savedData = {};
        try {
            savedData = JSON.parse(sessionStorage.getItem('edusphere_registration') || '{}') || {};
        } catch (e) {
            savedData = {};
        }

        const regionMap = {
            'Cameroon': ['Centre', 'Littoral', 'West', 'North West', 'South West', 'North', 'Far North', 'Adamawa', 'East', 'South'],
            'Nigeria': ['Lagos', 'Abuja FCT', 'Rivers', 'Kano', 'Oyo', 'Kaduna', 'Delta', 'Edo', 'Enugu', 'Anambra'],
            'Ghana': ['Greater Accra', 'Ashanti', 'Western', 'Eastern', 'Central', 'Northern', 'Volta', 'Upper East', 'Upper West'],
            'Kenya': ['Nairobi', 'Mombasa', 'Kisumu', 'Nakuru', 'Eldoret', 'Thika', 'Malindi', 'Nyeri', 'Machakos'],
            'South Africa': ['Gauteng', 'Western Cape', 'KwaZulu-Natal', 'Eastern Cape', 'Free State', 'Limpopo', 'Mpumalanga', 'North West'],
            'Other': ['Other']
        };

        const divisionMap = {
            'Centre': ['Mfoundi', 'Lekié', 'Nyong-et-Kéllé', 'Méfou-et-Afamba', 'Méfou-et-Akono', 'Mbam-et-Inoubou', 'Mbam-et-Kim', 'Haute-Sanaga'],
            'Littoral': ['Wouri', 'Nkam', 'Sanaga-Maritime', 'Moungo'],
            'West': ['Bamboutos', 'Haut-Nkam', 'Noun', 'Ndé', 'Hauts-Plateaux', 'Koung-Khi'],
            'North West': ['Mezam', 'Bui', 'Momo', 'Menchum', 'Donga-Mantung'],
            'South West': ['Fako', 'Meme', 'Ndian', 'Manyu', 'Kupe-Muanenguba'],
            'North': ['Bénoué', 'Mayo-Rey', 'Mayo-Louti', 'Faro'],
            'Far North': ['Diamaré', 'Logone-et-Chari', 'Mayo-Danay', 'Mayo-Kani', 'Mayo-Sava', 'Mayo-Tsanaga'],
            'Adamawa': ['Vina', 'Mayo-Banyo', 'Djérem', 'Mbéré', 'Faro-et-Déo'],
            'East': ['Lom-et-Djérem', 'Boumba-et-Ngoko', 'Haut-Nyong', 'Kadey'],
            'South': ['Océan', 'Vallée-du-Ntem', 'Mvila', 'Dja-et-Lobo'],
        };

        const subdivisionMap = {
            'Mfoundi': ['Yaoundé I', 'Yaoundé II', 'Yaoundé III', 'Yaoundé IV', 'Yaoundé V', 'Yaoundé VI', 'Yaoundé VII'],
            'Wouri': ['Douala I', 'Douala II', 'Douala III', 'Douala IV', 'Douala V', 'Douala VI'],
            'Fako': ['Buea', 'Limbe I', 'Limbe II', 'Tiko', 'Muyuka'],
            'Mezam': ['Bamenda I', 'Bamenda II', 'Bamenda III', 'Santa', 'Tubah'],
            'Bamboutos': ['Mbouda', 'Batcham', 'Babadjou'],
            'Haut-Nkam': ['Bafang', 'Kekem', 'Bana'],
            'Noun': ['Foumban', 'Foumbot', 'Koutaba', 'Magba'],
            'Bénoué': ['Garoua I', 'Garoua II', 'Garoua III', 'Pitoa', 'Lagdo'],
            'Diamaré': ['Maroua I', 'Maroua II', 'Maroua III', 'Petté', 'Méri'],
            'Vina': ['Ngaoundéré I', 'Ngaoundéré II', 'Ngaoundéré III', 'Martap'],
            'Méfou-et-Afamba': ['Soa', 'Mfou', 'Awaé'],
            'Lekié': ['Monatélé', 'Evodoula', 'Lobo', 'Sa\'a'],
            'Nyong-et-Kéllé': ['Mbandjock', 'Eséka', 'Matomb', 'Makak'],
            'Sanaga-Maritime': ['Edéa', 'Dizangué', 'Pouma'],
            'Moungo': ['Nkongsamba', 'Melong', 'Manjo', 'Loum'],
            'Momo': ['Mbengwi', 'Njiké', 'Batibo'],
            'Menchum': ['Fungom', 'Wum', 'Furu-Awa'],
            'Donga-Mantung': ['Nkambé', 'Ako', 'Nwa'],
            'Meme': ['Kumba I', 'Kumba II', 'Kumba III', 'Mbonge'],
            'Ndian': ['Mundemba', 'Ekondo-Titi', 'Kombo'],
            'Manyu': ['Mamfé', 'Tinto', 'Akok'],
            'Kupe-Muanenguba': ['Bangem', 'Tombel', 'Nguti'],
            'Mayo-Rey': ['Tcholliré', 'Rey Bouba', 'Touboro'],
            'Mayo-Louti': ['Guider', 'Figuil', 'Mayo-Oulo'],
            'Faro': ['Poli', 'Béka', 'Kontcha'],
            'Mayo-Danay': ['Yagoua', 'Kai-Kai', 'Maga'],
            'Mayo-Kani': ['Kaélé', 'Moulvoudaye', 'Mindif'],
            'Mayo-Sava': ['Mora', 'Tokombéré', 'Kolofata'],
            'Mayo-Tsanaga': ['Mokolo', 'Koza', 'Mogodé'],
            'Logone-et-Chari': ['Kousséri', 'Makary', 'Goulfey', 'Waza'],
            'Mbam-et-Inoubou': ['Bafia', 'Bokito', 'Deuk', 'Ombessa'],
            'Mbam-et-Kim': ['Ntui', 'Mbangassina', 'Ngoro'],
            'Haute-Sanaga': ['Nanga-Eboko', 'Minta', 'Bibey'],
            'Bui': ['Kumbo', 'Nkum', 'Jakiri', 'Mbiame'],
            'Océan': ['Kribi', 'Lobé', 'Akwa-Sud', 'Campo'],
            'Vallée-du-Ntem': ['Ambam', 'Ma\'an', 'Olamzé'],
            'Mvila': ['Ebolowa', 'Biwong-Bane', 'Biwong-Bulu'],
            'Dja-et-Lobo': ['Sangmélima', 'Mbang', 'Zoume'],
            'Lom-et-Djérem': ['Bertoua', 'Bétaré-Oya', 'Mandi'],
            'Boumba-et-Ngoko': ['Yokadouma', 'Mouloundou', 'Gari-Gombo'],
            'Haut-Nyong': ['Abong-Mbang', 'Doumé', 'Messok'],
            'Kadey': ['Batouri', 'Mbangue', 'Kette'],
            'Ndé': ['Bangangté', 'Bazou', 'Tonga'],
            'Hauts-Plateaux': ['Baham', 'Batié', 'Bandjoun'],
            'Koung-Khi': ['Bandja', 'Bayangam', 'Pète-Bandjoun'],
        };

        return {
            currentStep: savedData.currentStep || 1,
            registrationId: savedData.registrationId || null,
            lastSaved: savedData.lastSaved || null,
            showPassword: false,
            submitting: false,
            submitError: '',
            steps: [
                { label: 'School Info', status: 'active' },
                { label: 'Location', status: 'inactive' },
                { label: 'Admin Account', status: 'inactive' },
                { label: 'Review', status: 'inactive' },
            ],
            schoolTypes: [
                { value: 'nursery', label: 'Nursery' },
                { value: 'primary', label: 'Primary' },
                { value: 'secondary', label: 'Secondary' },
                { value: 'high_school', label: 'High School' },
                { value: 'college', label: 'College' },
                { value: 'university', label: 'University' },
                { value: 'vocational', label: 'Vocational' },
                { value: 'training_centre', label: 'Training Centre' },
            ],
            form: {
                schoolInfo: {
                    name: savedData.schoolInfo?.name || '',
                    type: savedData.schoolInfo?.type || '',
                    ownership: savedData.schoolInfo?.ownership || '',
                    motto: savedData.schoolInfo?.motto || '',
                    email: savedData.schoolInfo?.email || '',
                    phone: savedData.schoolInfo?.phone || '',
                },
                location: {
                    country: savedData.location?.country || '',
                    region: savedData.location?.region || '',
                    division: savedData.location?.division || '',
                    subdivision: savedData.location?.subdivision || '',
                    city: savedData.location?.city || '',
                    streetAddress: savedData.location?.streetAddress || '',
                },
                adminAccount: {
                    firstName: savedData.adminAccount?.firstName || '',
                    lastName: savedData.adminAccount?.lastName || '',
                    position: savedData.adminAccount?.position || '',
                    phone: savedData.adminAccount?.phone || '',
                    email: savedData.adminAccount?.email || '',
                    password: '',
                    confirmPassword: '',
                },
            },
            legal: {
                termsAccepted: false,
                privacyAccepted: false,
                dataProcessingAccepted: false,
            },
            errors: {},
            passwordChecks: { minLength: false, uppercase: false, lowercase: false, number: false, special: false },

            get stepLabel() {
                return this.steps[this.currentStep - 1]?.label || '';
            },

            get passwordStrength() {
                const checks = this.passwordChecks;
                const score = [checks.minLength, checks.uppercase, checks.lowercase, checks.number, checks.special].filter(Boolean).length;
                const pct = (score / 5) * 100;
                if (pct === 0) return { percent: 0, color: 'bg-gray-200', textColor: 'text-gray-400', label: 'No password' };
                if (pct <= 40) return { percent: pct, color: 'bg-red-500', textColor: 'text-red-600', label: 'Weak' };
                if (pct <= 60) return { percent: pct, color: 'bg-orange-500', textColor: 'text-orange-600', label: 'Fair' };
                if (pct <= 80) return { percent: pct, color: 'bg-yellow-500', textColor: 'text-yellow-600', label: 'Good' };
                return { percent: pct, color: 'bg-green-500', textColor: 'text-green-600', label: 'Strong' };
            },

            get regions() {
                return regionMap[this.form.location.country] || [];
            },

            get divisions() {
                return divisionMap[this.form.location.region] || [];
            },

            get subdivisions() {
                return subdivisionMap[this.form.location.division] || [];
            },

            onCountryChange() {
                this.form.location.region = '';
                this.form.location.division = '';
                this.form.location.subdivision = '';
            },

            onRegionChange() {
                this.form.location.division = '';
                this.form.location.subdivision = '';
            },

            validateField(field, value) {
                const errs = { ...this.errors };
                switch (field) {
                    case 'schoolInfo.name':
                        if (!value || value.trim().length < 3) errs[field] = 'School name must be at least 3 characters';
                        else delete errs[field];
                        break;
                    case 'schoolInfo.type':
                        if (!this.form.schoolInfo.type) errs[field] = 'Select a school type';
                        else delete errs[field];
                        break;
                    case 'schoolInfo.ownership':
                        if (!value) errs[field] = 'Ownership is required';
                        else delete errs[field];
                        break;
                    case 'schoolInfo.email':
                        if (!value || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) errs[field] = 'Enter a valid email address';
                        else delete errs[field];
                        break;
                    case 'schoolInfo.phone':
                        if (!value) errs[field] = 'Phone number is required';
                        else delete errs[field];
                        break;
                    case 'location.country':
                        if (!value) errs[field] = 'Country is required';
                        else delete errs[field];
                        break;
                    case 'location.region':
                        if (!value) errs[field] = 'Region is required';
                        else delete errs[field];
                        break;
                    case 'location.city':
                        if (!value) errs[field] = 'City is required';
                        else delete errs[field];
                        break;
                    case 'location.streetAddress':
                        if (!value) errs[field] = 'Street address is required';
                        else delete errs[field];
                        break;
                    case 'adminAccount.firstName':
                        if (!value || value.trim().length < 2) errs[field] = 'First name must be at least 2 characters';
                        else delete errs[field];
                        break;
                    case 'adminAccount.lastName':
                        if (!value || value.trim().length < 2) errs[field] = 'Last name must be at least 2 characters';
                        else delete errs[field];
                        break;
                    case 'adminAccount.phone':
                        if (!value) errs[field] = 'Phone number is required';
                        else delete errs[field];
                        break;
                    case 'adminAccount.email':
                        if (!value || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) errs[field] = 'Enter a valid email address';
                        else delete errs[field];
                        break;
                    case 'adminAccount.password':
                        if (!value || value.length < 8) errs[field] = 'Password must be at least 8 characters';
                        else delete errs[field];
                        break;
                    case 'adminAccount.confirmPassword':
                        if (value !== this.form.adminAccount.password) errs[field] = 'Passwords do not match';
                        else delete errs[field];
                        break;
                }
                this.errors = errs;
            },

            validatePassword() {
                const pwd = this.form.adminAccount.password || '';
                this.passwordChecks = {
                    minLength: pwd.length >= 8,
                    uppercase: /[A-Z]/.test(pwd),
                    lowercase: /[a-z]/.test(pwd),
                    number: /[0-9]/.test(pwd),
                    special: /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(pwd),
                };
                this.validateField('adminAccount.password', pwd);
            },

            validateStep(step) {
                const errs = {};
                if (step === 1) {
                    if (!this.form.schoolInfo.name || this.form.schoolInfo.name.trim().length < 3) errs['schoolInfo.name'] = 'School name must be at least 3 characters';
                    if (!this.form.schoolInfo.type) errs['schoolInfo.type'] = 'Select a school type';
                    if (!this.form.schoolInfo.ownership) errs['schoolInfo.ownership'] = 'Ownership is required';
                    if (!this.form.schoolInfo.email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.form.schoolInfo.email)) errs['schoolInfo.email'] = 'Enter a valid email address';
                    if (!this.form.schoolInfo.phone) errs['schoolInfo.phone'] = 'Phone number is required';
                } else if (step === 2) {
                    if (!this.form.location.country) errs['location.country'] = 'Country is required';
                    if (!this.form.location.region) errs['location.region'] = 'Region is required';
                    if (!this.form.location.city) errs['location.city'] = 'City is required';
                    if (!this.form.location.streetAddress) errs['location.streetAddress'] = 'Street address is required';
                } else if (step === 3) {
                    if (!this.form.adminAccount.firstName || this.form.adminAccount.firstName.trim().length < 2) errs['adminAccount.firstName'] = 'First name must be at least 2 characters';
                    if (!this.form.adminAccount.lastName || this.form.adminAccount.lastName.trim().length < 2) errs['adminAccount.lastName'] = 'Last name must be at least 2 characters';
                    if (!this.form.adminAccount.phone) errs['adminAccount.phone'] = 'Phone number is required';
                    if (!this.form.adminAccount.email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.form.adminAccount.email)) errs['adminAccount.email'] = 'Enter a valid email address';
                    if (!this.form.adminAccount.password || this.form.adminAccount.password.length < 8) errs['adminAccount.password'] = 'Password must be at least 8 characters';
                    if (this.form.adminAccount.password !== this.form.adminAccount.confirmPassword) errs['adminAccount.confirmPassword'] = 'Passwords do not match';
                }
                this.errors = errs;
                return Object.keys(errs).length === 0;
            },

            async nextStep() {
                if (!this.validateStep(this.currentStep)) return;
                await this.saveCurrentStep();
                if (this.currentStep < 4) {
                    this.steps[this.currentStep - 1].status = 'completed';
                    this.currentStep++;
                    this.steps[this.currentStep - 1].status = 'active';
                }
                this.errors = {};
            },

            goToStep(step) {
                if (step < this.currentStep) {
                    this.steps[this.currentStep - 1].status = this.currentStep === 4 ? 'completed' : 'active';
                    this.currentStep = step;
                    this.steps.forEach((s, i) => {
                        if (i < step - 1) s.status = 'completed';
                        else if (i === step - 1) s.status = 'active';
                        else s.status = 'inactive';
                    });
                }
            },

            prevStep() {
                if (this.currentStep > 1) {
                    this.steps[this.currentStep - 1].status = 'inactive';
                    this.currentStep--;
                    this.steps[this.currentStep - 1].status = 'active';
                    this.errors = {};
                }
            },

            async saveCurrentStep() {
                this.saveToSession();
                if (!this.registrationId) {
                    try {
                        const resp = await fetch(`${API_BASE}/start`, { method: 'POST' });
                        if (resp.ok) {
                            const data = await resp.json();
                            this.registrationId = data.data._id || data.data.id;
                            sessionStorage.setItem('edusphere_registration', JSON.stringify({ registrationId: this.registrationId, currentStep: this.currentStep }));
                        }
                    } catch (e) { }
                }

                const stepData = this.getStepData(this.currentStep);
                if (this.registrationId && stepData) {
                    try {
                        const resp = await fetch(`${API_BASE}/${this.registrationId}/step/${this.currentStep}`, {
                            method: 'PUT',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify(stepData),
                        });
                        if (resp.ok) this.lastSaved = new Date().toLocaleTimeString();
                    } catch (e) { }
                }
            },

            getStepData(step) {
                switch (step) {
                    case 1: return this.form.schoolInfo;
                    case 2: return this.form.location;
                    case 3: {
                        const { confirmPassword, ...admin } = this.form.adminAccount;
                        return admin;
                    }
                    default: return null;
                }
            },

            saveToSession() {
                const data = {
                    registrationId: this.registrationId,
                    currentStep: this.currentStep,
                    lastSaved: this.lastSaved,
                    schoolInfo: this.form.schoolInfo,
                    location: this.form.location,
                    adminAccount: { ...this.form.adminAccount, password: '', confirmPassword: '' },
                };
                sessionStorage.setItem('edusphere_registration', JSON.stringify(data));
            },

            generateAppId() {
                const year = new Date().getFullYear();
                const rand = Math.random().toString(36).substring(2, 8).toUpperCase();
                return `EDU-${year}-${rand}`;
            },

            async submitRegistration() {
                if (!this.legal.termsAccepted || !this.legal.privacyAccepted) return;
                this.submitting = true;
                this.submitError = '';

                await this.saveToSession();

                if (!this.registrationId) {
                    try {
                        const resp = await fetch(`${API_BASE}/start`, { method: 'POST' });
                        if (resp.ok) {
                            const data = await resp.json();
                            this.registrationId = data.data._id || data.data.id;
                        }
                    } catch (e) { }
                }

                if (this.registrationId) {
                    for (let s = 1; s <= 3; s++) {
                        const stepData = this.getStepData(s);
                        if (stepData) {
                            try {
                                await fetch(`${API_BASE}/${this.registrationId}/step/${s}`, {
                                    method: 'PUT',
                                    headers: { 'Content-Type': 'application/json' },
                                    body: JSON.stringify(stepData),
                                });
                            } catch (e) { }
                        }
                    }
                    try {
                        const resp = await fetch(`${API_BASE}/${this.registrationId}/submit`, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({
                                termsAccepted: this.legal.termsAccepted,
                                privacyAccepted: this.legal.privacyAccepted,
                                dataProcessingAccepted: this.legal.dataProcessingAccepted,
                            }),
                        });

                        if (resp.ok) {
                            const data = await resp.json();
                            const appId = data.data?.applicationId;
                            sessionStorage.removeItem('edusphere_registration');
                            window.location.href = appId
                                ? `{{ route('register.success', '') }}/${appId}`
                                : `{{ route('register.success') }}`;
                            this.submitting = false;
                            return;
                        }

                        const err = await resp.json();
                        this.submitError = err.message || 'Submission failed. Please try again.';
                        this.submitting = false;
                        return;
                    } catch (e) {
                        this.submitError = 'Network error. Please check your connection and try again.';
                        this.submitting = false;
                        return;
                    }
                }

                this.submitError = 'Could not connect to the server. Please try again.';
                this.submitting = false;
            },

            cancelRegistration() {
                if (confirm('Are you sure you want to cancel? Your progress will be lost.')) {
                    sessionStorage.removeItem('edusphere_registration');
                    window.location.href = '{{ route("home") }}';
                }
            },

            init() {
                let saved = {};
                try {
                    saved = JSON.parse(sessionStorage.getItem('edusphere_registration') || '{}') || {};
                } catch (e) {
                    saved = {};
                }
                if (saved.registrationId) this.registrationId = saved.registrationId;
                if (saved.currentStep) {
                    this.currentStep = saved.currentStep;
                    this.steps.forEach((s, i) => {
                        if (i < this.currentStep - 1) s.status = 'completed';
                        else if (i === this.currentStep - 1) s.status = 'active';
                        else s.status = 'inactive';
                    });
                }
                setInterval(() => {
                    if (this.currentStep > 0 && this.currentStep < 5) {
                        this.saveToSession();
                    }
                }, 30000);
            },
        };
    }
</script>
@endsection

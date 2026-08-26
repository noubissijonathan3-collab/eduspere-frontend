@extends('layouts.website')

@section('title', 'Verify Email - EduSphere')

@section('content')
<section class="min-h-[calc(100vh-8rem)] flex items-center justify-center py-16 bg-gray-50">
    <div class="max-w-lg w-full mx-auto px-4">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 lg:p-10">
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-gray-900">Verify Your Email Address</h1>
                <p class="text-gray-600 mt-2 text-sm">We've sent a verification code to the administrator email you provided during registration.</p>
            </div>

            @php
                $token = request()->query('token', '');
            @endphp
            <div id="verify-app" x-data="verificationApp()" x-init="init()">
                <template x-if="mode === 'verify'">
                    <div class="space-y-6">
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 text-center">
                            <p class="text-sm text-blue-800 font-medium">Application: <span class="font-mono">{{ $applicationId }}</span></p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 text-center mb-4">Enter Verification Code</label>
                            <div class="flex justify-center gap-3">
                                <template x-for="(d, i) in digits" :key="i">
                                    <input type="text" maxlength="1"
                                           x-ref="input${i}"
                                           x-model="digits[i]"
                                           @input="onDigitInput(i, $event)"
                                           @keydown.backspace="onDigitBackspace(i)"
                                           class="w-12 h-14 text-center text-xl font-bold border-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                                           :class="error ? 'border-red-400' : 'border-gray-300'">
                                </template>
                            </div>
                            <p class="text-xs text-red-500 text-center mt-2" x-show="error" x-text="error"></p>
                        </div>

                        <button type="button" @click="verifyOtp"
                                class="w-full bg-blue-600 text-white px-6 py-2.5 rounded-lg font-semibold hover:bg-blue-700 transition shadow-lg"
                                :disabled="verifying"
                                x-text="verifying ? 'Verifying...' : 'Verify Email'">
                        </button>

                        <div class="text-center space-y-2">
                            <p class="text-sm text-gray-500">Didn't receive the email?</p>
                            <button type="button" @click="resendCode" class="text-blue-600 hover:underline text-sm font-medium" x-text="resendText"></button>
                        </div>

                        <div class="border-t pt-4 text-center">
                            <button type="button" @click="mode = 'change-email'" class="text-sm text-gray-500 hover:text-gray-700">Change Email Address</button>
                        </div>

                        <div x-show="successMsg" class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm text-center" x-text="successMsg"></div>
                    </div>
                </template>

                <template x-if="mode === 'change-email'">
                    <div class="space-y-6">
                        <h2 class="text-lg font-semibold text-gray-900 text-center">Change Email Address</h2>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">New Email Address</label>
                            <input type="email" x-model="newEmail" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" placeholder="admin@example.com">
                            <p class="text-xs text-red-500 mt-1" x-show="emailError" x-text="emailError"></p>
                        </div>

                        <button type="button" @click="changeEmail"
                                class="w-full bg-blue-600 text-white px-6 py-2.5 rounded-lg font-semibold hover:bg-blue-700 transition"
                                x-text="changing ? 'Updating...' : 'Update Email'">
                        </button>

                        <div class="text-center">
                            <button type="button" @click="mode = 'verify'" class="text-sm text-gray-500 hover:text-gray-700">Back to Verification</button>
                        </div>

                        <div x-show="changeMsg" class="text-sm text-center font-medium" :class="changeMsg.includes('sent') ? 'text-green-600' : 'text-red-600'" x-text="changeMsg"></div>
                    </div>
                </template>

                <template x-if="mode === 'verified'">
                    <div class="text-center space-y-6">
                        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto">
                            <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <h2 class="text-xl font-bold text-gray-900">Email Verified Successfully!</h2>
                        <p class="text-gray-600 text-sm">Your email has been verified. Your application is now awaiting review by the EduSphere team.</p>
                        <a href="{{ route('home') }}" class="inline-block bg-blue-600 text-white px-8 py-2.5 rounded-lg font-semibold hover:bg-blue-700 transition">Return to Home</a>
                    </div>
                </template>
            </div>
        </div>
    </div>
</section>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
    function verificationApp() {
        const applicationId = '{{ $applicationId }}';
        const API = window.EDUSPHERE_API + '/api/v1/registration';

        return {
            mode: 'verify',
            digits: ['', '', '', '', '', ''],
            error: '',
            successMsg: '',
            verifying: false,
            resendText: 'Resend Verification Email',
            newEmail: '',
            emailError: '',
            changing: false,
            changeMsg: '',

            init() {
                const params = new URLSearchParams(window.location.search);
                const token = params.get('token');
                if (token) {
                    this.verifyWithToken(token);
                }
            },

            async verifyWithToken(token) {
                this.verifying = true;
                try {
                    const resp = await fetch(`${API}/application/${applicationId}/verify-token?token=${encodeURIComponent(token)}`);
                    if (resp.ok) {
                        this.mode = 'verified';
                    } else {
                        const err = await resp.json();
                        this.error = err.message || 'Verification link is invalid or expired. Please enter the OTP code from your email instead.';
                    }
                } catch (e) {
                    this.error = 'Network error. Try entering the OTP code manually below.';
                }
                this.verifying = false;
            },

            onDigitInput(index, event) {
                const value = event.target.value;
                if (!/^\d*$/.test(value)) {
                    this.digits[index] = '';
                    return;
                }
                if (value && index < 5) {
                    this.$refs['input' + (index + 1)][0]?.focus();
                }
                this.error = '';
            },

            onDigitBackspace(index) {
                if (!this.digits[index] && index > 0) {
                    this.$refs['input' + (index - 1)][0]?.focus();
                }
            },

            get otp() {
                return this.digits.join('');
            },

            async verifyOtp() {
                if (this.otp.length !== 6) {
                    this.error = 'Please enter the complete 6-digit code';
                    return;
                }
                this.verifying = true;
                this.error = '';
                this.successMsg = '';

                try {
                    const resp = await fetch(`${API}/application/${applicationId}/verify-otp`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ otp: this.otp }),
                    });
                    if (resp.ok) {
                        this.mode = 'verified';
                    } else {
                        const err = await resp.json();
                        this.error = err.message || 'Verification failed';
                    }
                } catch (e) {
                    this.error = 'Network error. Please try again.';
                }
                this.verifying = false;
            },

            async resendCode() {
                this.resendText = 'Sending...';
                this.error = '';
                try {
                    const resp = await fetch(`${API}/application/${applicationId}/resend`, { method: 'POST' });
                    if (resp.ok) {
                        this.successMsg = 'A new verification code has been sent to your email.';
                        this.digits = ['', '', '', '', '', ''];
                        setTimeout(() => this.successMsg = '', 5000);
                    } else {
                        const err = await resp.json();
                        this.error = err.message || 'Failed to resend';
                    }
                } catch (e) {
                    this.error = 'Network error. Please try again.';
                }
                this.resendText = 'Resend Verification Email';
            },

            async changeEmail() {
                if (!this.newEmail || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.newEmail)) {
                    this.emailError = 'Enter a valid email address';
                    return;
                }
                this.emailError = '';
                this.changing = true;
                this.changeMsg = '';

                try {
                    const resp = await fetch(`${API}/application/${applicationId}/change-email`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ email: this.newEmail }),
                    });
                    if (resp.ok) {
                        this.changeMsg = 'Email updated. A new verification code has been sent.';
                        setTimeout(() => {
                            this.mode = 'verify';
                            this.digits = ['', '', '', '', '', ''];
                        }, 2000);
                    } else {
                        const err = await resp.json();
                        this.changeMsg = err.message || 'Failed to update email';
                    }
                } catch (e) {
                    this.changeMsg = 'Network error. Please try again.';
                }
                this.changing = false;
            },
        };
    }
</script>
@endsection

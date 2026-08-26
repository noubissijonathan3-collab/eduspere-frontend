@extends('layouts.website')

@section('title', 'Sign In - EduSphere')

@section('content')
<section class="min-h-[calc(100vh-8rem)] flex items-center justify-center py-16 bg-gray-50">
    <div class="max-w-md w-full mx-auto px-4">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            <div class="text-center mb-8">
                <a href="{{ route('home') }}" class="inline-flex items-center space-x-2 mb-6">
                    <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center">
                        <span class="text-white font-bold text-lg">E</span>
                    </div>
                    <span class="text-2xl font-bold text-gray-900">EduSphere</span>
                </a>
                <h1 class="text-2xl font-bold text-gray-900">Welcome Back</h1>
                <p class="text-gray-600 mt-2">Sign in to access your school workspace.</p>
            </div>

            <div x-data="loginApp()" class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <input type="email" x-model="email" @input="error = ''" class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" :class="error ? 'border-red-400' : 'border-gray-300'" placeholder="your@email.com">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" x-model="password" @input="error = ''" class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" :class="error ? 'border-red-400' : 'border-gray-300'" placeholder="Enter your password">
                </div>

                <p x-show="error" class="text-sm text-red-600" x-text="error"></p>

                <button type="button" @click="login" :disabled="loading"
                    class="w-full bg-blue-600 text-white px-6 py-2.5 rounded-lg font-semibold hover:bg-blue-700 transition shadow-lg disabled:opacity-50"
                    x-text="loading ? 'Signing in...' : 'Sign In'"></button>
            </div>

            <div class="mt-6 pt-6 border-t border-gray-100 text-center">
                <p class="text-gray-600">Don't have an account? <a href="{{ route('register') }}" class="text-blue-600 hover:underline font-medium">Register Your School</a></p>
            </div>
        </div>
    </div>
</section>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
function loginApp() {
    const API = window.EDUSPHERE_API + '/api/v1/auth';

    return {
        email: '',
        password: '',
        error: '',
        loading: false,

        async login() {
            if (!this.email || !this.password) {
                this.error = 'Email and password are required';
                return;
            }
            this.loading = true;
            this.error = '';

            try {
                const resp = await fetch(`${API}/login`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email: this.email, password: this.password }),
                });

                const data = await resp.json();

                if (resp.ok) {
                    localStorage.setItem('edusphere_token', data.data.accessToken);
                    localStorage.setItem('edusphere_refresh', data.data.refreshToken);
                    localStorage.setItem('edusphere_school', JSON.stringify(data.data.school));
                    localStorage.setItem('edusphere_user', JSON.stringify(data.data.user));
                    window.location.href = data.data.redirect || '/dashboard';
                } else {
                    this.error = data.message || 'Login failed';
                }
            } catch (e) {
                this.error = 'Network error. Please try again.';
            }
            this.loading = false;
        },
    };
}
</script>
@endsection

@extends('layouts.parent')

@section('title', 'Parent Dashboard')

@section('content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Parent Portal</h1>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-gray-200 p-5"><p class="text-sm text-gray-500">Children Enrolled</p><p class="text-2xl font-bold text-gray-900 mt-1">—</p></div>
        <div class="bg-white rounded-xl border border-gray-200 p-5"><p class="text-sm text-gray-500">Upcoming Fees</p><p class="text-2xl font-bold text-gray-900 mt-1">—</p></div>
        <div class="bg-white rounded-xl border border-gray-200 p-5"><p class="text-sm text-gray-500">New Messages</p><p class="text-2xl font-bold text-gray-900 mt-1">—</p></div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-8 text-center">
        <p class="text-gray-400 text-lg">Parent portal coming soon.</p>
        <p class="text-gray-400 text-sm mt-1">Track your child's academic progress, fees, and communication.</p>
    </div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Access Denied')
@section('page-title', 'Access Denied')
@section('content')
<div class="mt-16 text-center">
    <div class="text-6xl mb-4">🔒</div>
    <h2 class="text-xl font-semibold text-gray-900 mb-2">403 — Forbidden</h2>
    <p class="text-sm text-gray-500 mb-6">{{ $message ?? 'You do not have permission to access this resource.' }}</p>
    <a href="{{ route('dashboard') }}" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
        Back to Dashboard
    </a>
</div>
@endsection

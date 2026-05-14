@extends('errors.layout')
@section('title', 'Something Went Wrong — ClinicOS')
@section('icon-bg', 'bg-red-100')
@section('icon')
    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
    </svg>
@endsection
@section('heading', 'Something Went Wrong')
@section('message', 'We encountered an unexpected issue. Please try again or contact support if the problem persists.')
@section('action')
    <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors no-underline">
        Back to Dashboard
    </a>
@endsection

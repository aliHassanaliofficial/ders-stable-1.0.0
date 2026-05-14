@extends('errors.layout')
@section('title', 'Access Denied — ClinicOS')
@section('icon-bg', 'bg-red-100')
@section('icon')
    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m0 0v2m0-2h2m-2 0H10m9.364-7.364A9 9 0 1112 3a9 9 0 017.364 4.636z"/>
    </svg>
@endsection
@section('heading', 'Access Denied')
@section('message', $message ?? 'You do not have permission to perform this action.')
@section('action')
    <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors no-underline">
        Back to Dashboard
    </a>
@endsection

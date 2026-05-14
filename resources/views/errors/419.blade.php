@extends('errors.layout')
@section('title', 'Session Expired — ClinicOS')
@section('icon-bg', 'bg-blue-100')
@section('icon')
    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
    </svg>
@endsection
@section('heading', 'Session Expired')
@section('message', 'Your session has expired. Please sign in again to continue.')
@section('action')
    <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors no-underline">
        Sign In Again
    </a>
@endsection

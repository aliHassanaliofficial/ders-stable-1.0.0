@extends('errors.layout')
@section('title', 'Page Not Found — ClinicOS')
@section('icon-bg', 'bg-yellow-100')
@section('icon')
    <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
    </svg>
@endsection
@section('heading', 'Page Not Found')
@section('message', 'The page you are looking for does not exist or has been moved.')
@section('action')
    <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors no-underline">
        Back to Dashboard
    </a>
@endsection

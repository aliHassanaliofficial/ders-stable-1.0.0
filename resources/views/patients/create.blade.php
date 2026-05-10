@extends('layouts.app')

@section('title', 'New Patient')
@section('page-title', 'New Patient')
@section('page-subtitle', 'Create a new patient record')

@section('content')
<div class="mt-4 max-w-2xl">
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h2 class="text-sm font-semibold text-gray-900">Patient Information</h2>
        </div>
        <form method="POST" action="{{ route('patients.store') }}" class="px-6 py-5 space-y-5">
            @csrf
            @include('patients._form', ['patient' => null])
            <div class="flex gap-3 pt-2">
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors">
                    Create Patient
                </button>
                <a href="{{ route('patients.index') }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

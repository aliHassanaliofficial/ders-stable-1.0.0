@extends('layouts.app')

@section('title', 'Edit — ' . $patient->name)
@section('page-title', $patient->name)
@section('page-subtitle', 'Edit patient information')

@section('header-actions')
    <a href="{{ route('patients.show', $patient) }}" class="text-sm text-gray-500 hover:text-gray-700">← Back to Profile</a>
@endsection

@section('content')
<div class="mt-4 max-w-2xl">
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h2 class="text-sm font-semibold text-gray-900">Edit Patient Information</h2>
        </div>
        <form method="POST" action="{{ route('patients.update', $patient) }}" class="px-6 py-5 space-y-5">
            @csrf
            @method('PUT')
            @include('patients._form', compact('patient'))
            <div class="flex gap-3 pt-2">
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors">
                    Save Changes
                </button>
                <a href="{{ route('patients.show', $patient) }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    {{-- Danger Zone: Delete --}}
    <div class="mt-5 bg-white rounded-xl border border-red-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-red-100 bg-red-50">
            <h2 class="text-sm font-semibold text-red-700">Danger Zone</h2>
        </div>
        <div class="px-6 py-4" x-data="{ open: false }">
            <p class="text-sm text-gray-600 mb-3">
                Deleting this patient will permanently remove all their visit history, medications, and files.
                This action is logged and <strong>cannot be undone</strong>.
            </p>
            <button @click="open=true"
                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-colors">
                Delete Patient
            </button>

            {{-- Password Confirm Modal --}}
            <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
                <div class="bg-white rounded-2xl shadow-xl p-6 w-full max-w-sm mx-4">
                    <h3 class="text-base font-semibold text-gray-900 mb-1">Confirm Deletion</h3>
                    <p class="text-sm text-gray-500 mb-4">
                        You are about to delete <strong>{{ $patient->name }}</strong>.
                        Enter your password to confirm.
                    </p>
                    <form method="POST" action="{{ route('patients.destroy', $patient) }}">
                        @csrf
                        @method('DELETE')
                        <input type="password" name="_password" placeholder="Your password" required autofocus
                               class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm mb-3 focus:outline-none focus:ring-2 focus:ring-red-500">
                        @error('_password')
                            <p class="text-xs text-red-500 mb-2">{{ $message }}</p>
                        @enderror
                        <div class="flex gap-2">
                            <button type="submit"
                                    class="flex-1 py-2.5 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg transition-colors">
                                Yes, Delete
                            </button>
                            <button type="button" @click="open=false"
                                    class="flex-1 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition-colors">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

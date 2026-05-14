<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#2563EB">
    <link rel="manifest" href="/manifest.json">
    <link rel="icon" type="image/x-icon" href="/icon.ico">
    <title>@yield('title', 'DERS') — Doctor's Examination Room</title>
    @vite('resources/js/app.js')
</head>
<body class="h-full" x-data="{ sidebarOpen: false }">

<div class="flex h-full">

    {{-- ── Offline Indicator ────────────────────────────────────────────────── --}}
    <div id="offline-indicator" class=" hidden fixed top-0 left-0 right-0 z-[10000] bg-yellow-500 text-white text-center text-xs font-medium py-1">
        You are offline — some features may be unavailable
    </div>

    {{-- ── Mobile Sidebar Backdrop ────────────────────────────────────────── --}}
    <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 bg-gray-900 bg-opacity-50 z-40 lg:hidden" @click="sidebarOpen = false" x-cloak></div>

    {{-- ── Sidebar ─────────────────────────────────────────────────────── --}}
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-60 bg-white border-r border-gray-200 flex flex-col flex-shrink-0 transition-transform duration-200 ease-in-out lg:translate-x-0 lg:static lg:flex">
        {{-- Logo & Mobile Close --}}
        <div class="flex items-center justify-between px-4 py-4 border-b border-gray-100 lg:justify-start lg:gap-2">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <div>
                    <div class="font-semibold text-gray-900 text-sm leading-none">DERS</div>
                    <div class="text-xs text-gray-400 mt-0.5">Exam Room System</div>
                </div>
            </div>
            <button @click="sidebarOpen = false" class="lg:hidden text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Doctor info --}}
        <div class="px-4 py-3 border-b border-gray-100">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-blue-700 font-semibold text-sm">
                    {{ optional(auth()->user())->initials ?? '??' }}
                </div>
                <div class="min-w-0">
                    <div class="text-sm font-medium text-gray-900 truncate">{{ optional(auth()->user())->name ?? 'Doctor' }}</div>
                    <div class="text-xs text-gray-400 truncate">{{ optional(auth()->user())->specialization ?? '' }}</div>
                </div>
            </div>
        </div>

        {{-- Search --}}
        <div class="px-3 py-3 border-b border-gray-100">
            <form action="{{ route('patients.index') }}" method="GET">
                <div class="relative">
                    <input type="text" name="q" placeholder="Search patients…"
                           class="w-full pl-8 pr-3 py-1.5 text-sm bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           value="{{ request('q') }}">
                    <svg class="absolute left-2.5 top-2 w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/>
                    </svg>
                </div>
            </form>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-3 py-3 space-y-0.5 overflow-y-auto">
            <a href="{{ route('dashboard') }}"
               class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dashboard
            </a>
            <a href="{{ route('patients.index') }}"
               class="sidebar-link {{ request()->routeIs('patients.*') ? 'active' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Patients
            </a>
        </nav>

        {{-- License Info --}}
        <div x-data="licenseInfo()" x-init="init()" class="px-3 py-3 border-t border-gray-100">
            <template x-if="loading">
                <div class="text-xs text-gray-400 text-center py-1">Loading license...</div>
            </template>
            <template x-if="!loading && error">
                <div class="text-xs text-red-500 text-center py-1" x-text="error"></div>
            </template>
            <template x-if="!loading && !error && data">
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">License</span>
                        <span class="text-xs font-semibold" :class="daysClass" x-text="daysText"></span>
                    </div>
                    <button @click="resetLicense" class="sidebar-link w-full text-left text-xs text-red-500 hover:bg-red-50 hover:text-red-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        Reset License
                    </button>
                </div>
            </template>
        </div>

        {{-- Logout --}}
        <div class="px-3 py-3 border-t border-gray-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar-link w-full text-left text-red-500 hover:bg-red-50 hover:text-red-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Sign Out
                </button>
            </form>
        </div>
    </aside>

    {{-- ── Main content ────────────────────────────────────────────────── --}}
    <main class="flex-1 flex flex-col min-w-0 overflow-hidden">

        {{-- Top bar --}}
        <header class="bg-white border-b border-gray-200 px-6 py-3 flex items-center justify-between flex-shrink-0">
            <div class="flex items-center gap-3">
                {{-- Mobile Hamburger --}}
                <button @click="sidebarOpen = true" class="lg:hidden -ml-2 p-2 text-gray-500 hover:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div>
                    <h1 class="text-base font-semibold text-gray-900">@yield('page-title', 'Dashboard')</h1>
                    @hasSection('page-subtitle')
                        <p class="text-xs text-gray-400 mt-0.5">@yield('page-subtitle')</p>
                    @endif
                </div>
            </div>
            <div class="flex items-center gap-2">
                @yield('header-actions')
            </div>
        </header>

        {{-- Flash messages --}}
        <div class="px-6 pt-4">
            @foreach(['success' => 'green', 'error' => 'red', 'info' => 'blue', 'warning' => 'yellow'] as $type => $color)
                @if(session($type))
                    <div x-data="{ show: true }" x-show="show" x-transition
                         class="mb-3 flex items-start gap-2 px-4 py-3 bg-{{ $color }}-50 border border-{{ $color }}-200 rounded-lg text-sm text-{{ $color }}-800">
                        <span class="flex-1">{{ session($type) }}</span>
                        <button @click="show=false" class="text-{{ $color }}-400 hover:text-{{ $color }}-600 mt-0.5">✕</button>
                    </div>
                @endif
            @endforeach

            @if($errors->any())
                <div class="mb-3 px-4 py-3 bg-red-50 border border-red-200 rounded-lg text-sm text-red-800">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        {{-- Page content --}}
        <div class="flex-1 overflow-y-auto px-6 pb-6">
            @yield('content')
        </div>
    </main>
</div>

<div x-data="toastHandler()" x-init="init()">
    <template x-for="(toast, i) in toasts" :key="i">
        <div x-show="toast.show" x-transition:enter="transform ease-out duration-300"
             x-transition:enter-start="translate-x-full opacity-0"
             x-transition:enter-end="translate-x-0 opacity-100"
             x-transition:leave="transform ease-in duration-200"
             x-transition:leave-start="translate-x-0 opacity-100"
             x-transition:leave-end="translate-x-full opacity-0"
             class="fixed top-4 right-4 z-[9999] flex items-start gap-3 px-4 py-3 rounded-xl shadow-lg border min-w-[320px] max-w-md"
             :class="toast.bg + ' ' + toast.border + ' ' + toast.text">
            <span class="text-lg" x-text="toast.icon"></span>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium" x-text="toast.title"></p>
                <p x-show="toast.message" class="text-xs mt-0.5 opacity-90" x-text="toast.message"></p>
            </div>
            <button @click="dismiss(i)" class="opacity-60 hover:opacity-100 flex-shrink-0">&times;</button>
        </div>
    </template>
</div>

<script>
function toastHandler() {
    return {
        toasts: [],
        init() {
            // Read flash messages from Blade session and convert to toasts
            const flashes = [
                @if(session('success'))  { type: 'success',  title: 'Success',  message: '{{ session('success') }}' }, @endif
                @if(session('error'))    { type: 'error',    title: 'Error',    message: '{{ session('error') }}' }, @endif
                @if(session('info'))     { type: 'info',     title: 'Info',     message: '{{ session('info') }}' }, @endif
                @if(session('warning'))  { type: 'warning',  title: 'Warning',  message: '{{ session('warning') }}' }, @endif
            ];
            flashes.forEach(f => this.add(f.type, f.title, f.message));
        },
        add(type, title, message) {
            const config = {
                success: { bg: 'bg-green-50', border: 'border-green-200', text: 'text-green-800', icon: '\u2705' },
                error:   { bg: 'bg-red-50',   border: 'border-red-200',   text: 'text-red-800',   icon: '\u26A0\uFE0F' },
                info:    { bg: 'bg-blue-50',  border: 'border-blue-200',  text: 'text-blue-800',  icon: '\u2139\uFE0F' },
                warning: { bg: 'bg-yellow-50',border: 'border-yellow-200',text: 'text-yellow-800',icon: '\u26A0\uFE0F' },
            };
            const c = config[type] || config.info;
            const toast = { ...c, title, message, show: true };
            this.toasts.push(toast);
            setTimeout(() => { toast.show = false; }, 5000);
        },
        dismiss(i) { if (this.toasts[i]) this.toasts[i].show = false; },
    };
}

function licenseInfo() {
    return {
        loading: true,
        error: null,
        data: null,
        daysRemaining: 0,
        async init() {
            try {
                const info = await window.ders.app.getInfo();
                if (info && info.license && info.license.expiresAt) {
                    this.data = info.license;
                    const now = new Date();
                    const expires = new Date(info.license.expiresAt);
                    this.daysRemaining = Math.max(0, Math.ceil((expires - now) / (1000 * 60 * 60 * 24)));
                } else {
                    this.error = 'No license data';
                }
            } catch (e) {
                this.error = 'Unavailable';
            } finally {
                this.loading = false;
            }
        },
        get daysClass() {
            if (this.daysRemaining > 30) return 'text-green-600';
            if (this.daysRemaining > 7) return 'text-yellow-600';
            return 'text-red-600';
        },
        get daysText() {
            if (this.daysRemaining <= 0) return 'Expired';
            return this.daysRemaining + ' day' + (this.daysRemaining !== 1 ? 's' : '');
        },
        resetLicense() {
            if (confirm('Reset license? This will require re-activation.')) {
                window.ders.license.reset();
            }
        },
    };
}
</script>
@stack('scripts')
</body>
</html>

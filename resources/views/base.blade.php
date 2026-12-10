<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Stage Manager')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-brand-50 via-white to-rosebrand-50 text-slate-800">

    <nav class="sticky top-0 z-40 border-b-2 border-brand-300 bg-white/95 shadow-sm backdrop-blur">
        <div class="max-w-7xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3 md:gap-6">
                <a href="{{ route('espace') }}" class="flex shrink-0 items-center">
                    <img src="{{ asset('images/stage-manager-logo.png') }}" alt="Stage Manager — Gestion pédagogique" class="h-9 w-auto sm:h-10">
                </a>

                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.programs.index') }}" class="text-sm font-medium text-slate-600 hover:text-brand-700">Programmes</a>
                    <a href="{{ route('admin.students.index') }}" class="text-sm font-medium text-slate-600 hover:text-brand-700">Stagiaires</a>
                    <a href="{{ route('admin.supervisors.index') }}" class="text-sm font-medium text-slate-600 hover:text-brand-700">Encadrants</a>
                    <a href="{{ route('admin.enrollments.index') }}" class="text-sm font-medium text-slate-600 hover:text-brand-700">Inscriptions</a>
                @endif
                @if (in_array(auth()->user()->role, ['admin', 'encadrant']))
                    <a href="{{ route('reviews.index') }}" class="text-sm font-medium text-slate-600 hover:text-brand-700">Livrables</a>
                @endif
                @if (auth()->user()->role === 'stagiaire')
                    <a href="{{ route('stagiaire.dashboard') }}" class="text-sm font-medium text-slate-600 hover:text-brand-700">Mon espace</a>
                @endif
                @if (auth()->user()->role === 'encadrant')
                    <a href="{{ route('encadrant.dashboard') }}" class="text-sm font-medium text-slate-600 hover:text-brand-700">Mes stagiaires et tâches</a>
                @endif
                @if (auth()->user()->unreadNotifications()->exists())
                    <a href="{{ route('notifications.index') }}" class="text-xs rounded-full bg-rosebrand-600 text-white px-3 py-1.5 shadow-sm">
                        {{ auth()->user()->unreadNotifications()->count() }} nouvelle(s)
                    </a>
                @else
                    <a href="{{ route('notifications.index') }}" class="text-sm font-medium text-slate-600 hover:text-brand-700">Notifications</a>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-3 text-sm">
                <span class="rounded-full bg-brand-50 px-3 py-1.5 font-medium text-brand-700">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="rounded-lg px-3 py-1.5 text-sm font-medium text-rosebrand-600 hover:bg-rosebrand-50">Déconnexion</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-6 md:py-8">
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

</body>
</html>
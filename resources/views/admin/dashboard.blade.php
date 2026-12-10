
@extends('base')

@section('title', 'Administration')

@section('content')
<div class="brand-card p-5 sm:p-8">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-rosebrand-600">Administration</p>
            <h1 class="mt-1 text-2xl font-bold text-brand-900">Bienvenue, {{ auth()->user()->name }}</h1>
        </div>
        <a href="{{ route('admin.students.create') }}" class="pink-button">+ Nouveau stagiaire</a>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
        <div class="rounded-xl border border-brand-100 bg-brand-50 p-4"><p class="text-sm text-brand-700">Stagiaires</p><p class="mt-1 text-3xl font-bold text-brand-900">{{ $stats['students'] }}</p></div>
        <div class="rounded-xl border border-rosebrand-100 bg-rosebrand-50 p-4"><p class="text-sm text-rosebrand-600">Inscriptions actives</p><p class="mt-1 text-3xl font-bold text-brand-900">{{ $stats['active_enrollments'] }}</p></div>
        <div class="rounded-xl border border-brand-100 bg-white p-4"><p class="text-sm text-brand-700">Programmes actifs</p><p class="mt-1 text-3xl font-bold text-brand-900">{{ $stats['programs'] }}</p></div>
        <div class="rounded-xl border border-rosebrand-100 bg-white p-4"><p class="text-sm text-rosebrand-600">Livrables en attente</p><p class="mt-1 text-3xl font-bold text-brand-900">{{ $stats['pending_submissions'] }}</p></div>
    </div>
    <div class="relative mt-6 h-64 rounded-2xl border border-brand-100 bg-white p-5">
        <h2 class="mb-3 font-semibold text-brand-900">Répartition des inscriptions</h2>
        <canvas id="enrollment-chart" class="h-full w-full"
                data-en-cours="{{ $chartData['en_cours'] }}"
                data-terminee="{{ $chartData['terminee'] }}"
                data-abandonnee="{{ $chartData['abandonnee'] }}"></canvas>
    </div>
    <div class="mt-4">

        <a href="{{ route('admin.programs.index') }}" class="brand-link font-semibold">
            Gérer les programmes
        </a>
        <a href="{{ route('reviews.index') }}" class="ml-4 brand-link font-semibold">
            Consulter les livrables
        </a>
        <a href="{{ route('admin.enrollments.index') }}" class="ml-4 brand-link font-semibold">
            Suivre la progression des stagiaires
        </a>
        
    </div>
</div>
@endsection


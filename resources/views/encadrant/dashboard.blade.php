@extends('base')

@section('title', 'Espace encadrant')

@section('content')
    <div class="brand-card p-6 sm:p-8">
        <p class="text-sm font-semibold uppercase tracking-wide text-rosebrand-600">Espace encadrant</p>
        <h1 class="mt-1 text-2xl font-bold text-brand-900">Bienvenue, {{ auth()->user()->name }}</h1>
        <p class="mt-2 text-slate-600">Suivez vos stagiaires et accompagnez leurs livrables. Votre affectation à un programme vous permet d’y créer des tâches.</p>

        <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-xl border border-brand-100 bg-brand-50 p-4">
                <p class="text-sm text-brand-700">Stagiaires encadrés</p>
                <p class="mt-1 text-3xl font-bold text-brand-900">{{ $stats['students'] }}</p>
            </div>
            <div class="rounded-xl border border-rosebrand-100 bg-rosebrand-50 p-4">
                <p class="text-sm text-rosebrand-600">Inscriptions actives</p>
                <p class="mt-1 text-3xl font-bold text-brand-900">{{ $stats['active_enrollments'] }}</p>
            </div>
            <div class="rounded-xl border border-brand-100 bg-white p-4">
                <p class="text-sm text-brand-700">Livrables en attente</p>
                <p class="mt-1 text-3xl font-bold text-brand-900">{{ $stats['pending_submissions'] }}</p>
            </div>
        </div>

        <a href="{{ route('reviews.index') }}" class="brand-button mt-6">
            Consulter et évaluer les livrables
        </a>
    </div>

    <section class="mt-8">
        <div class="mb-4">
            <h2 class="text-xl font-bold text-brand-900">Mes stagiaires et leurs tâches</h2>
            <p class="mt-1 text-sm text-slate-600">
                Les tâches créées dans un module sont visibles par les stagiaires inscrits au même programme.
            </p>
        </div>

        @forelse ($enrollments as $enrollment)
            <article class="brand-card mb-5 overflow-hidden">
                <div class="flex flex-wrap items-start justify-between gap-3 border-b border-brand-100 bg-white p-5">
                    <div>
                        <h3 class="font-semibold text-brand-900">{{ $enrollment->student->name }}</h3>
                        <p class="mt-1 text-sm text-slate-600">
                            {{ $enrollment->program->title }} ·
                            {{ \App\Models\Enrollment::STATUSES[$enrollment->status] ?? $enrollment->status }}
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('reviews.final.edit', $enrollment) }}"
                           class="brand-link text-sm font-medium hover:underline">Évaluation finale</a>
                        <a href="{{ route('reviews.index', ['student_id' => $enrollment->student_id]) }}"
                           class="brand-link text-sm font-medium hover:underline">Voir ses livrables</a>
                    </div>
                </div>

                <div class="border-b border-brand-100 bg-brand-50/60 px-5 py-4">
                    @if ($enrollment->assigned_tasks_count > 0)
                    <div class="mb-2 flex items-center justify-between gap-3 text-sm">
                        <p class="font-medium text-brand-900">
                            {{ $enrollment->validated_tasks_count }} / {{ $enrollment->assigned_tasks_count }} tâches validées
                        </p>
                        <p class="font-semibold text-brand-700">{{ $enrollment->progress_percentage }}%</p>
                    </div>
                    <div
                        role="progressbar"
                        aria-label="Progression de {{ $enrollment->student->name }}"
                        aria-valuemin="0"
                        aria-valuemax="100"
                        aria-valuenow="{{ $enrollment->progress_percentage }}"
                        class="h-2 overflow-hidden rounded-full bg-white"
                    >
                        <div class="h-full rounded-full bg-rosebrand-500 transition-all" style="width: {{ $enrollment->progress_percentage }}%"></div>
                    </div>
                    @else
                        <p class="text-sm text-slate-500">Aucune tâche attribuée pour le moment.</p>
                    @endif
                </div>

                <div class="space-y-4 p-5">
                    @forelse ($enrollment->program->modules as $module)
                        <div class="rounded-xl border border-brand-100 p-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <h4 class="font-semibold text-brand-900">Module {{ $module->position }} : {{ $module->title }}</h4>
                                <a href="{{ route('encadrant.tasks.create', $module) }}"
                                   class="brand-link text-sm font-medium hover:underline">+ Ajouter une tâche</a>
                            </div>

                            @forelse ($module->tasks as $task)
                                <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-3 text-sm">
                                    <span>{{ $task->title }}</span>
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('encadrant.tasks.edit', $task) }}" class="brand-link hover:underline">Modifier</a>
                                        <form method="POST" action="{{ route('encadrant.tasks.destroy', $task) }}"
                                              onsubmit="return confirm('Supprimer cette tâche ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rosebrand-600 hover:underline">Supprimer</button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <p class="mt-3 text-sm text-slate-500">Aucune tâche dans ce module.</p>
                            @endforelse
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Ce programme ne contient pas encore de module. Demandez à l’administration d’en créer un.</p>
                    @endforelse
                </div>
            </article>
        @empty
            <div class="brand-card p-6 text-slate-500">Aucun stagiaire ne vous est affecté pour le moment.</div>
        @endforelse

        <div class="mt-5">
            <a href="{{ route('reviews.index') }}" class="brand-button">Consulter les livrables à traiter</a>
        </div>
    </section>
@endsection
@extends('base')

@section('title', 'Mon espace')

@section('content')
    <p class="text-sm font-semibold uppercase tracking-wide text-rosebrand-600">Mon espace</p>
    <h1 class="text-2xl font-bold text-brand-900">Bienvenue, {{ auth()->user()->name }}</h1>
    <p class="text-sm text-slate-600 mb-8">Voici tes formations.</p>

    <h2 class="text-xl font-bold mb-4">En cours</h2>

    @if ($upcoming->isNotEmpty())
        <div class="brand-card p-5 mb-6">
            <h2 class="text-lg font-semibold text-brand-900 mb-3">Prochaines échéances</h2>
            <div class="divide-y">
                @foreach ($upcoming as $item)
                    <div class="py-3 flex items-center justify-between gap-4">
                        <div>
                            <p class="font-medium">{{ $item['task']->title }}</p>
                            <p class="text-sm text-gray-500">{{ $item['enrollment']->program->title }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium">{{ $item['deadline']->format('d/m/Y') }}</p>
                            <a href="{{ route('stagiaire.tasks.show', [$item['enrollment'], $item['task']]) }}" class="text-xs brand-link hover:underline">Voir la tâche</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @forelse ($current as $enrollment)
        <div class="brand-card p-6 mb-4">
            <h3 class="text-lg font-semibold">{{ $enrollment->program->title }}</h3>
            <p class="text-sm text-gray-600 mt-1">
                {{ \App\Models\Program::DOMAINS[$enrollment->program->domain] ?? $enrollment->program->domain }}
                · {{ \App\Models\Program::LEVELS[$enrollment->program->level] ?? $enrollment->program->level }}
            </p>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-4 text-sm">
                <div>
                    <p class="text-gray-500">Début</p>
                    <p class="font-medium">{{ $enrollment->start_date->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Fin prévue</p>
                    <p class="font-medium">{{ $enrollment->expected_end_date?->format('d/m/Y') ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Encadrant</p>
                    <p class="font-medium">{{ $enrollment->supervisor->name ?? 'Non affecté' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Contenu</p>
                    <p class="font-medium">
                        {{ $enrollment->program->modules()->count() }} modules ·
                        {{ $enrollment->program->tasks()->count() }} tâches
                    </p>
                </div>
            </div>

            <div class="mt-5">
                <div class="flex items-center justify-between text-sm">
                    <span class="font-medium">Progression</span>
                    <span>{{ $enrollment->progress_percentage }}%</span>
                </div>
                <div class="mt-2 h-2 overflow-hidden rounded-full bg-gray-200">
                    <div class="h-full rounded-full bg-gradient-to-r from-brand-600 to-rosebrand-500" style="width: {{ $enrollment->progress_percentage }}%"></div>
                </div>
                <p class="mt-2 text-sm text-gray-600">
                    {{ $enrollment->validated_tasks_count }} / {{ $enrollment->total_tasks_count }} tâches validées
                    · {{ $enrollment->submission_count }} livrable{{ $enrollment->submission_count === 1 ? '' : 's' }} soumis
                    · {{ $enrollment->pending_submissions_count }} en attente de validation
                </p>
            </div>

            <a href="{{ route('stagiaire.parcours', $enrollment) }}"
               class="brand-button mt-5">
                Voir mon parcours
            </a>
        </div>
    @empty
        <div class="brand-card p-6 text-slate-500">
            Aucune formation en cours. Contacte l'administrateur pour être inscrit à un programme.
        </div>
    @endforelse

    @if ($history->isNotEmpty())
        <h2 class="text-xl font-bold mt-10 mb-4">Historique</h2>

        <div class="brand-card overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-brand-50 text-left text-brand-700">
                    <tr>
                        <th class="px-4 py-3">Programme</th>
                        <th class="px-4 py-3">Début</th>
                        <th class="px-4 py-3">Fin</th>
                        <th class="px-4 py-3">Statut</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($history as $enrollment)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $enrollment->program->title }}</td>
                            <td class="px-4 py-3">{{ $enrollment->start_date->format('d/m/Y') }}</td>
                            <td class="px-4 py-3">{{ $enrollment->actual_end_date?->format('d/m/Y') ?? '-' }}</td>
                            <td class="px-4 py-3">{{ \App\Models\Enrollment::STATUSES[$enrollment->status] ?? $enrollment->status }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('stagiaire.parcours', $enrollment) }}" class="brand-link hover:underline">Voir</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
@extends('base')

@section('title', 'Inscriptions')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Inscriptions</h1>
        <a href="{{ route('admin.enrollments.create') }}"
           class="pink-button">+ Nouvelle inscription</a>
    </div>

    <form method="GET" class="mb-4 flex flex-wrap gap-2">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Nom du stagiaire..."
               class="w-full md:w-64 border-gray-300 rounded-md">

        <select name="program" class="border-gray-300 rounded-md">
            <option value="">Tous les programmes</option>
            @foreach ($programs as $p)
                <option value="{{ $p->id }}" @selected(request('program') == $p->id)>{{ $p->title }}</option>
            @endforeach
        </select>

        <select name="status" class="border-gray-300 rounded-md">
            <option value="">Tous les statuts</option>
            @foreach (\App\Models\Enrollment::STATUSES as $key => $label)
                <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
            @endforeach
        </select>

        <button class="brand-button">Filtrer</button>
    </form>

    <div class="brand-card overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-brand-50 text-left text-brand-700">
                <tr>
                    <th class="px-4 py-3">Stagiaire</th>
                    <th class="px-4 py-3">Programme</th>
                    <th class="px-4 py-3">Encadrant</th>
                    <th class="px-4 py-3">Début</th>
                    <th class="px-4 py-3">Fin prévue</th>
                    <th class="px-4 py-3">Statut</th>
                    <th class="px-4 py-3">Progression</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($enrollments as $enrollment)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $enrollment->student->name }}</td>
                        <td class="px-4 py-3">{{ $enrollment->program->title }}</td>
                        <td class="px-4 py-3">{{ $enrollment->supervisor->name ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $enrollment->start_date->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">{{ $enrollment->expected_end_date?->format('d/m/Y') ?? '-' }}</td>
                        <td class="px-4 py-3">{{ \App\Models\Enrollment::STATUSES[$enrollment->status] ?? $enrollment->status }}</td>
                        <td class="min-w-[12rem] px-4 py-3">
                            @if ($enrollment->assigned_tasks_count > 0)
                            <div class="mb-2 flex items-center justify-between gap-3 text-xs">
                                <span>{{ $enrollment->validated_tasks_count }} / {{ $enrollment->assigned_tasks_count }} tâches validées</span>
                                <span class="font-semibold text-brand-700">{{ $enrollment->progress_percentage }}%</span>
                            </div>
                            <div
                                role="progressbar"
                                aria-label="Progression de {{ $enrollment->student->name }} dans {{ $enrollment->program->title }}"
                                aria-valuemin="0"
                                aria-valuemax="100"
                                aria-valuenow="{{ $enrollment->progress_percentage }}"
                                class="h-2 overflow-hidden rounded-full bg-brand-50"
                            >
                                <div class="h-full rounded-full bg-rosebrand-500" style="width: {{ $enrollment->progress_percentage }}%"></div>
                            </div>
                            @else
                                <span class="text-xs text-slate-500">Aucune tâche attribuée</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.enrollments.edit', $enrollment) }}"
                               class="brand-link hover:underline">Modifier</a>
                            <a href="{{ route('reviews.final.edit', $enrollment) }}"
                               class="ml-3 brand-link hover:underline">Évaluation finale</a>
                            <a href="{{ route('reports.student', $enrollment) }}"
                               class="ml-3 brand-link hover:underline">Rapport PDF</a>
                            @if ($enrollment->status === 'terminee')
                                <a href="{{ route('reports.certificate', $enrollment) }}"
                                   class="ml-3 text-rosebrand-600 hover:underline">Attestation</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-6 text-center text-gray-500">Aucune inscription.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $enrollments->links() }}</div>
@endsection
@extends('base')

@section('title', $enrollment->program->title)

@section('content')
    <a href="{{ route('stagiaire.dashboard') }}" class="text-sm brand-link hover:underline">&larr; Mon espace</a>

    <div class="brand-card p-6 mt-3 mb-8">
        <h1 class="text-2xl font-bold">{{ $enrollment->program->title }}</h1>
        <p class="text-sm text-gray-600 mt-1">
            {{ \App\Models\Program::DOMAINS[$enrollment->program->domain] ?? $enrollment->program->domain }}
            · {{ \App\Models\Program::LEVELS[$enrollment->program->level] ?? $enrollment->program->level }}
            · du {{ $enrollment->start_date->format('d/m/Y') }}
            au {{ $enrollment->expected_end_date?->format('d/m/Y') ?? '?' }}
            · Encadrant : {{ $enrollment->supervisor->name ?? 'Non affecté' }}
        </p>

        @if ($enrollment->program->description)
            <p class="mt-4">{{ $enrollment->program->description }}</p>
        @endif

        @if ($enrollment->program->objectives)
            <h3 class="font-semibold mt-4">Objectifs</h3>
            <p class="text-sm">{!! nl2br(e($enrollment->program->objectives)) !!}</p>
        @endif

        @if ($enrollment->program->prerequisites)
            <h3 class="font-semibold mt-4">Prérequis</h3>
            <p class="text-sm">{!! nl2br(e($enrollment->program->prerequisites)) !!}</p>
        @endif

        @if ($enrollment->program->tools)
            <h3 class="font-semibold mt-4">Outils</h3>
            <p class="text-sm">{!! nl2br(e($enrollment->program->tools)) !!}</p>
        @endif
    </div>
    <div class="mb-6 flex flex-wrap gap-3">
        <a href="{{ route('reports.student', $enrollment) }}"
           class="brand-button">Télécharger mon rapport</a>
        @if ($enrollment->status === 'terminee')
            <a href="{{ route('reports.certificate', $enrollment) }}"
               class="pink-button">Télécharger mon attestation</a>
        @endif
    </div>

    <h2 class="text-xl font-bold mb-4">Modules</h2>

    @forelse ($enrollment->program->modules as $module)
        <div class="brand-card mb-4">

            <div class="px-4 py-3 border-b">
                <p class="font-semibold">Module {{ $module->position }} : {{ $module->title }}</p>
                @if ($module->description)
                    <p class="text-sm text-gray-600 mt-1">{{ $module->description }}</p>
                @endif
            </div>

            @if ($module->tasks->isEmpty())
                <p class="px-4 py-3 text-sm text-gray-500">Aucune tâche dans ce module.</p>
            @else
                <ul class="divide-y">
                    @foreach ($module->tasks as $task)
                        @php $deadline = $enrollment->deadlineFor($task); @endphp
                        @php
                            $status = $taskStatuses[$task->id] ?? 'a_faire';
                            $statusLabels = [
                                'a_faire' => 'À faire',
                                'en_cours' => 'En cours',
                                'soumise' => 'Soumise',
                                'a_corriger' => 'À corriger',
                                'validee' => 'Validée',
                                'en_retard' => 'En retard',
                            ];
                            $statusClasses = [
                                'a_faire' => 'bg-slate-100 text-slate-700',
                                'en_cours' => 'bg-brand-50 text-brand-700',
                                'soumise' => 'bg-amber-50 text-amber-800',
                                'a_corriger' => 'bg-rosebrand-50 text-rosebrand-700',
                                'validee' => 'bg-green-50 text-green-700',
                                'en_retard' => 'bg-red-50 text-red-700',
                            ];
                        @endphp
                        <li class="px-4 py-3 flex items-center justify-between text-sm">
                            <div>
                                <a href="{{ route('stagiaire.tasks.show', [$enrollment, $task]) }}"
                                   class="font-medium brand-link hover:underline">
                                    {{ $task->position }}. {{ $task->title }}
                                </a>
                                <span class="text-gray-500">
                                    · {{ \App\Models\Task::DIFFICULTIES[$task->difficulty] ?? $task->difficulty }}
                                </span>
                                <span class="ml-2 inline-flex rounded-full px-2.5 py-1 text-xs font-medium {{ $statusClasses[$status] }}">
                                    {{ $statusLabels[$status] }}
                                </span>
                            </div>
                            <div class="text-gray-600 whitespace-nowrap">
                                @if ($deadline)
                                    À rendre avant le {{ $deadline->format('d/m/Y') }}
                                @else
                                    Pas de date limite
                                @endif
                                @if (in_array($status, ['a_faire', 'en_retard']))
                                    <form method="POST" action="{{ route('stagiaire.tasks.start', [$enrollment, $task]) }}" class="mt-2 text-right">
                                        @csrf
                                        <button type="submit" class="brand-link font-medium hover:underline">Commencer</button>
                                    </form>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    @empty
        <div class="brand-card p-6 text-slate-500">Ce programme n'a pas encore de module.</div>
    @endforelse
@endsection
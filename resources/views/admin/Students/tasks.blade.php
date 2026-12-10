@extends('base')

@section('title', 'Tâches de '.$student->name)

@section('content')
    <a href="{{ route('admin.students.index') }}" class="brand-link text-sm hover:underline">&larr; Retour aux stagiaires</a>

    <div class="mb-6 mt-3">
        <p class="text-sm font-semibold uppercase tracking-wide text-rosebrand-600">Affectation des tâches</p>
        <h1 class="text-2xl font-bold text-brand-900">{{ $student->name }}</h1>
        <p class="mt-1 text-sm text-slate-600">Coche les tâches que ce stagiaire doit réaliser pour chaque programme.</p>
    </div>

    @forelse ($enrollments as $enrollment)
        @php
            $assignedTaskIds = $enrollment->tasks->modelKeys();
            $availableTasks = $enrollment->program->modules->flatMap(fn ($module) => $module->tasks);
        @endphp
        <section class="brand-card mb-6 overflow-hidden">
            <div class="border-b border-brand-100 bg-brand-50 p-5">
                <h2 class="text-lg font-semibold text-brand-900">{{ $enrollment->program->title }}</h2>
                <p class="mt-1 text-sm text-slate-600">
                    Début : {{ $enrollment->start_date->format('d/m/Y') }}
                    · Encadrant : {{ $enrollment->supervisor->name ?? 'Non affecté' }}
                </p>
            </div>

            <form method="POST" action="{{ route('admin.students.tasks.update', [$student, $enrollment]) }}" class="p-5">
                @csrf
                @method('PUT')

                @if ($enrollment->program->modules->isNotEmpty())
                    @foreach ($enrollment->program->modules as $module)
                        <fieldset class="mb-5 rounded-xl border border-slate-200 p-4">
                            <legend class="px-2 font-semibold text-brand-800">
                                Module {{ $module->position }} : {{ $module->title }}
                            </legend>

                            @if ($module->tasks->isNotEmpty())
                                @foreach ($module->tasks as $task)
                            @php
                                $hasSubmissions = $enrollment->submissions()->where('task_id', $task->id)->exists();
                                $hasStarted = $enrollment->taskProgresses()->where('task_id', $task->id)->exists();
                                $locked = $hasSubmissions || $hasStarted;
                            @endphp
                            <label class="flex items-start gap-3 border-t border-slate-100 py-3 first:border-0">
                                <input
                                    type="checkbox"
                                    name="tasks[]"
                                    value="{{ $task->id }}"
                                    class="mt-1 rounded border-slate-300 text-brand-600 focus:ring-brand-500"
                                    @checked($locked || in_array($task->id, old('tasks', $assignedTaskIds)))
                                    @disabled($locked)
                                >
                                @if ($locked)
                                    <input type="hidden" name="tasks[]" value="{{ $task->id }}">
                                @endif
                                <span>
                                    <span class="font-medium text-slate-800">{{ $task->title }}</span>
                                    @if ($task->deadline_offset_days !== null)
                                        <span class="ml-2 text-xs text-slate-500">Échéance : J+{{ $task->deadline_offset_days }}</span>
                                    @endif
                                    @if ($locked)
                                        <span class="ml-2 text-xs font-medium text-amber-700">Déjà commencée : affectation conservée</span>
                                    @endif
                                    @if ($task->description)
                                        <span class="mt-1 block text-sm text-slate-600">{{ $task->description }}</span>
                                    @endif
                                </span>
                            </label>
                                @endforeach
                            @else
                                <p class="py-2 text-sm text-slate-500">Aucune tâche créée dans ce module.</p>
                            @endif
                        </fieldset>
                    @endforeach
                @else
                    <p class="mb-5 text-sm text-slate-500">Ce programme ne contient aucun module pour le moment.</p>
                @endif

                @if ($availableTasks->isEmpty())
                    <div class="mb-5 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
                        <p>Ce programme n’a pas encore de tâches à attribuer. Crée d’abord un module et ses tâches.</p>
                        <a href="{{ route('admin.programs.show', $enrollment->program) }}"
                           class="mt-2 inline-flex font-semibold text-brand-700 hover:underline">
                            Ouvrir le programme et créer ses tâches
                        </a>
                    </div>
                @endif

                <div class="flex flex-wrap items-center gap-3">
                    <button type="submit" class="brand-button">Enregistrer les tâches</button>
                    <span class="text-sm text-slate-500">{{ $assignedTaskIds ? count($assignedTaskIds) : 0 }} tâche(s) actuellement attribuée(s)</span>
                </div>
            </form>
        </section>
    @empty
        <div class="brand-card p-6">
            <p class="text-slate-700">Ce stagiaire n’a pas d’inscription en cours. Inscris-le à un programme avant de lui attribuer des tâches.</p>
            <a href="{{ route('admin.enrollments.create', ['student' => $student->id]) }}" class="brand-button mt-4">
                Inscrire au programme
            </a>
        </div>
    @endforelse
@endsection

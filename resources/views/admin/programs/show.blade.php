@extends('base')

@section('title', $program->title)

@section('content')

 <a href="{{ route('admin.programs.index') }}" class="text-sm brand-link hover:underline">&larr; Retour aux programmes</a>
 <div class="brand-card p-6 mt-3 mb-8">
    <h1 class="text-2xl font-bold mb-6">{{ $program->title }}</h1>
    <p class="text-sm text-gray-600 mt-1">
        {{ App\Models\Program::DOMAINS[$program->domain] ?? $program->domain }}
        . {{ App\Models\Program::LEVELS[$program->level] ?? $program->level }}
        . {{ $program->duration_value }} {{ $program->duration_unit }}
        . {{ App\Models\Program::STATUSES[$program->status] ?? $program->status }}
    </p>
    @if ($program->description)
        <p class="mt-3">{{ $program->description }}</p>
    @endif
</div>

    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-brand-900">Modules</h2>
        <a href="{{ route('admin.modules.create', $program) }}"
           class="pink-button">+ Nouveau module</a>
    </div>
    @forelse ( $program->modules as $module )
    <div class="brand-card p-4 mb-4">
        <div class="px-4 py-3 border-b flex items-center justify-between">
            <div>
            <span class="semi-bold">{{ $module->position }} : {{ $module->title }}</span>
            @if ($module->duration_days)
                <span class="text-sm text-gray-600 ml-2">{{ $module->duration_days }} jours</span>
            @endif
            </div>
            <div class="text-sm whitespace-nowrap">
                    <a href="{{ route('admin.tasks.create', $module) }}" class="text-rosebrand-600 font-medium hover:underline">+ Tâche</a>
                    <a href="{{ route('admin.modules.edit', $module) }}" class="ml-3 brand-link hover:underline">Modifier</a>
                    <form method="POST" action="{{ route('admin.modules.destroy', $module) }}" class="inline"
                          onsubmit="return confirm('Supprimer ce module ? Ses tâches seront aussi supprimées.')">
                        @csrf
                        @method('DELETE')
                        <button class="ml-3 text-red-600 hover:underline">Supprimer</button>
                    </form>
                </div>
        </div>
         @if ($module->tasks->isEmpty())
                <p class="px-4 py-3 text-sm text-gray-500">Aucune tâche dans ce module.</p>
            @else
                <ul class="divide-y">
                    @foreach ($module->tasks as $task)
                        <li class="px-4 py-3 flex items-center justify-between text-sm">
                            <div>
                                <span class="font-medium">{{ $task->position }}. {{ $task->title }}</span>
                                <span class="text-gray-500">
                                    · {{ \App\Models\Task::DIFFICULTIES[$task->difficulty] ?? $task->difficulty }}
                                    @if ($task->deadline_offset_days !== null)
                                        · J+{{ $task->deadline_offset_days }}
                                    @endif
                                    @if ($task->max_score)
                                        · /{{ $task->max_score }}
                                    @endif
                                </span>
                                @if ($task->expected_deliverables)
                                    <p class="mt-1 text-slate-600">Livrables : {{ $task->expected_deliverables }}</p>
                                @endif
                            </div>

                            <div class="whitespace-nowrap">
                                <a href="{{ route('admin.tasks.edit', $task) }}" class="brand-link hover:underline">Modifier</a>
                                <form method="POST" action="{{ route('admin.tasks.destroy', $task) }}" class="inline"
                                      onsubmit="return confirm('Supprimer cette tâche ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="ml-3 text-red-600 hover:underline">Supprimer</button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    @empty
        <div class="brand-card p-6 text-slate-500">
            Aucun module pour le moment. Clique sur « + Nouveau module ».
        </div>
    @endforelse
@endsection

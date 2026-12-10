@extends('base')

@section('title', 'Programmes')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Programmes de formation</h1>
        <a href="{{ route('admin.programs.create') }}"
           class="pink-button">+ Nouveau programme</a>
    </div>

    <form method="GET" class="mb-4 flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Rechercher par titre..."
               class="w-full md:w-80 border-gray-300 rounded-md">
        <button class="brand-button">Rechercher</button>
    </form>

    <div class="brand-card overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-brand-50 text-left text-brand-700">
                <tr>
                    <th class="px-4 py-3">Titre</th>
                    <th class="px-4 py-3">Domaine</th>
                    <th class="px-4 py-3">Niveau</th>
                    <th class="px-4 py-3">Durée</th>
                    <th class="px-4 py-3">Modules</th>
                    <th class="px-4 py-3">Statut</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($programs as $program)
                    <tr>
                        <td class="px-4 py-3 font-medium"><a href="{{ route('admin.programs.show', $program) }}" 
                            class="brand-link font-medium hover:underline">{{ $program->title }}</a></td>
                        <td class="px-4 py-3">{{ \App\Models\Program::DOMAINS[$program->domain] ?? $program->domain }}</td>
                        <td class="px-4 py-3">{{ \App\Models\Program::LEVELS[$program->level] ?? $program->level }}</td>
                        <td class="px-4 py-3">{{ $program->duration_value }} {{ $program->duration_unit }}</td>
                        <td class="px-4 py-3">{{ $program->modules_count }}</td>
                        <td class="px-4 py-3">{{ \App\Models\Program::STATUSES[$program->status] ?? $program->status }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.programs.edit', $program) }}"
                               class="brand-link hover:underline">Modifier</a>

                            <form method="POST" action="{{ route('admin.programs.destroy', $program) }}"
                                  class="inline"
                                  onsubmit="return confirm('Supprimer ce programme ? Ses modules et ses tâches seront aussi supprimés.')">
                                @csrf
                                @method('DELETE')
                                <button class="ml-3 text-red-600 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                            Aucun programme pour le moment.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $programs->links() }}</div>
@endsection
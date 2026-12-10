@extends('base')

@section('title', 'Stagiaires')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold text-brand-900">Stagiaires</h1>
        <a href="{{ route('admin.students.create') }}"
           class="pink-button">+ Nouveau stagiaire</a>
    </div>

    @if (session('temp_password'))
        <div class="mb-4 rounded border border-amber-300 bg-amber-50 p-4 text-sm">
            <strong>Mot de passe pour {{ session('temp_email') }} :</strong>
            <code class="ml-2 rounded bg-white px-2 py-1">{{ session('temp_password') }}</code>
        </div>
    @endif

    <form method="GET" class="mb-4 flex flex-wrap gap-2">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Nom ou e-mail"
               class="w-full rounded-md border-gray-300 md:w-64">
        <select name="status" class="rounded-md border-gray-300">
            <option value="">Tous les statuts</option>
            <option value="actif" @selected(request('status') === 'actif')>Actif</option>
            <option value="suspendu" @selected(request('status') === 'suspendu')>Suspendu</option>
        </select>
        <button type="submit" class="brand-button">Filtrer</button>
    </form>

    <div class="brand-card overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-brand-50 text-left text-brand-700">
                <tr>
                    <th class="px-4 py-3">Nom</th>
                    <th class="px-4 py-3">E-mail</th>
                    <th class="px-4 py-3">Statut</th>
                    <th class="px-4 py-3">Inscriptions</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($students as $student)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $student->name }}</td>
                        <td class="px-4 py-3">{{ $student->email }}</td>
                        <td class="px-4 py-3">
                            {{ $student->status === 'actif' ? 'Actif' : 'Suspendu' }}
                        </td>
                        <td class="px-4 py-3">{{ $student->enrollments_count }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.students.edit', $student) }}"
                               class="brand-link hover:underline">Modifier</a>
                            <a href="{{ route('admin.students.tasks.edit', $student) }}"
                               class="ml-3 text-rosebrand-600 hover:underline">+ Tâches</a>
                            <form method="POST" action="{{ route('admin.students.toggle', $student) }}" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="ml-3 text-amber-700 hover:underline">
                                    {{ $student->status === 'actif' ? 'Suspendre' : 'Réactiver' }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.students.password', $student) }}" class="inline">
                                @csrf
                                <button type="submit" class="ml-3 text-gray-700 hover:underline"
                                        onclick="return confirm('Réinitialiser le mot de passe à password ?')">
                                    Réinitialiser
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">Aucun stagiaire trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $students->links() }}</div>
@endsection

@extends('base')

@section('title', 'Encadrants')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-brand-900">Encadrants</h1>
            <p class="mt-1 text-sm text-slate-600">Gérez les comptes de vos encadrants.</p>
        </div>
        <a href="{{ route('admin.supervisors.create') }}" class="brand-button">+ Nouvel encadrant</a>
    </div>

    @if (session('temp_password'))
        <div class="mb-4 rounded-xl border border-brand-100 bg-brand-50 p-4 text-sm text-brand-900">
            <strong>Mot de passe pour {{ session('temp_email') }} :</strong>
            <code class="ml-2 rounded bg-white px-2 py-1">{{ session('temp_password') }}</code>
        </div>
    @endif

    <div class="brand-card overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-brand-50 text-left text-brand-700">
                <tr>
                    <th class="px-4 py-3">Nom</th>
                    <th class="px-4 py-3">E-mail</th>
                    <th class="px-4 py-3">Téléphone</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($supervisors as $supervisor)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $supervisor->name }}</td>
                        <td class="px-4 py-3">{{ $supervisor->email }}</td>
                        <td class="px-4 py-3">{{ $supervisor->phone ?: '—' }}</td>
                        <td class="px-4 py-3 text-right">
                            <form method="POST" action="{{ route('admin.supervisors.password', $supervisor) }}" class="inline">
                                @csrf
                                <button type="submit" class="brand-link hover:underline"
                                        onclick="return confirm('Réinitialiser le mot de passe à password ?')">
                                    Réinitialiser le mot de passe
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-slate-500">Aucun encadrant enregistré.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $supervisors->links() }}</div>
@endsection

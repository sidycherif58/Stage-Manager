@extends('base')

@section('title', 'Nouvel encadrant')

@section('content')
    <h1 class="mb-1 text-2xl font-bold text-brand-900">Nouvel encadrant</h1>
    <p class="mb-6 text-sm text-slate-600">
        Le mot de passe initial du compte sera
        <code class="rounded bg-brand-50 px-2 py-1 font-semibold text-brand-700">password</code>.
    </p>

    <div class="brand-card max-w-3xl p-6">
        <form method="POST" action="{{ route('admin.supervisors.store') }}" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700">Nom complet</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="255"
                       class="mt-1 block w-full rounded-lg border-slate-300">
                @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700">Adresse e-mail</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="255"
                       class="mt-1 block w-full rounded-lg border-slate-300">
                @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium text-slate-700">Téléphone (facultatif)</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone') }}" maxlength="30"
                       class="mt-1 block w-full rounded-lg border-slate-300">
                @error('phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-4">
                <button type="submit" class="brand-button">Créer l’encadrant</button>
                <a href="{{ route('admin.supervisors.index') }}" class="brand-link text-sm">Annuler</a>
            </div>
        </form>
    </div>
@endsection

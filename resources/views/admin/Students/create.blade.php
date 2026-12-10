@extends('base')

@section('title', 'Nouveau stagiaire')

@section('content')
    <h1 class="mb-1 text-2xl font-bold">Nouveau stagiaire</h1>
    <p class="mb-6 text-sm text-slate-600">Le mot de passe initial du compte sera <code class="rounded bg-brand-50 px-2 py-1 font-semibold text-brand-700">password</code>.</p>

    <div class="max-w-3xl rounded bg-white p-6 shadow">
        <form method="POST" action="{{ route('admin.students.store') }}">
            @csrf
            @include('admin.students._form')
            <div class="mt-6 flex items-center gap-4">
                <button type="submit" class="rounded-md bg-gray-800 px-4 py-2 text-white">Créer le stagiaire</button>
                <a href="{{ route('admin.students.index') }}" class="text-sm hover:underline">Annuler</a>
            </div>
        </form>
    </div>
@endsection

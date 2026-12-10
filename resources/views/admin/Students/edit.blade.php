@extends('base')

@section('title', 'Modifier le stagiaire')

@section('content')
    <h1 class="mb-6 text-2xl font-bold">Modifier le stagiaire</h1>

    <div class="max-w-3xl rounded bg-white p-6 shadow">
        <form method="POST" action="{{ route('admin.students.update', $student) }}">
            @csrf
            @method('PUT')
            @include('admin.students._form')
            <div class="mt-6 flex items-center gap-4">
                <button type="submit" class="rounded-md bg-gray-800 px-4 py-2 text-white">Enregistrer</button>
                <a href="{{ route('admin.students.index') }}" class="text-sm hover:underline">Annuler</a>
            </div>
        </form>
    </div>
@endsection

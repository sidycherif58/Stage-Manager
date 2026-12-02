@extends('base')

@section('title', 'Modifier le programme')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Modifier le programme</h1>

    <div class="bg-white p-6 rounded shadow max-w-3xl">
        <form method="POST" action="{{ route('admin.programs.update', $program) }}">
            @csrf
            @method('PUT')

            @include('admin.programs._form')

            <div class="mt-6 flex items-center gap-4">
                <button class="px-4 py-2 bg-gray-800 text-white rounded-md">Mettre à jour</button>
                <a href="{{ route('admin.programs.index') }}" class="text-sm hover:underline">Annuler</a>
            </div>
        </form>
    </div>
    
@endsection
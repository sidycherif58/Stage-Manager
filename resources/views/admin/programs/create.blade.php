@extends('base')

@section('title', 'Nouveau programme')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Nouveau programme</h1>

    <div class="brand-card p-6 max-w-3xl">
        <form method="POST" action="{{ route('admin.programs.store') }}">
            @csrf

            @include('admin.programs._form')

            <div class="mt-6 flex items-center gap-4">
                <button class="brand-button">Enregistrer</button>
                <a href="{{ route('admin.programs.index') }}" class="text-sm hover:underline">Annuler</a>
            </div>
        </form>
    </div>
@endsection
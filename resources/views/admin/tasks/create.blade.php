@extends('base')

@section('title', 'Nouvelle tâche')

@section('content')
    <h1 class="text-2xl font-bold mb-1">Nouvelle tâche</h1>
    <p class="text-sm text-gray-600 mb-6">Module : {{ $module->title }}</p>

    <div class="brand-card p-6 max-w-3xl">
        @php($routePrefix = auth()->user()->isAdmin() ? 'admin' : 'encadrant')
        <form method="POST" action="{{ route($routePrefix.'.tasks.store', $module) }}" enctype="multipart/form-data">
            @csrf

            @include('admin.tasks._form')

            <div class="mt-6 flex items-center gap-4">
                <button class="brand-button">Enregistrer</button>
                <a href="{{ auth()->user()->isAdmin() ? route('admin.programs.show', $module->program_id) : route('encadrant.dashboard') }}"
                   class="text-sm hover:underline">Annuler</a>
            </div>
        </form>
    </div>
@endsection
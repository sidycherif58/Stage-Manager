@extends('base')

@section('title', 'Modifier le module')

@section('content')

    <h1 class="text-2xl font-bold mb-1">Modifier le module</h1>
    <p class="text-sm text-gray-600 mb-6">Program:{{$module->program->title }}</p>

<div class="brand-card max-w-3xl p-6">
    <form method="POST" action="{{ route('admin.modules.update', $module) }}">
        @csrf
        @method('PUT')
        @include('admin.modules._form')

        <div class="mt-6 flex items-center gap-4">
            <button class="brand-button">Mettre à jour</button>
            <a href="{{ route('admin.programs.show', $module->program_id) }}" class="text-sm hover:underline"> Annuler </a>
        </div>

    </form>
</div>

@endsection
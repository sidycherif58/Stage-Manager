@extends('base')

@section('title', 'Nouveau module')

@section('content')

<h1 class="text-2xl font-bold mb-1">Nouveau modules</h1>
<p class="text-sm text-gray-600 mb-6">Program:{{ $program->title }}</p>

<div class="brand-card max-w-3xl p-6">
    <form method="POST" action="{{ route('admin.modules.store', $program) }}">
    @csrf
        @include('admin.modules._form')

        <div class="mt-6 flex items-center gap-4"   >
            <button class="brand-button">Enregistrer</button>
            <a href="{{ route ('admin.programs.show', $program)}}" class="text-sm hover:underline"> Annuler </a>
        </div>
    </form>
    @error('title')
    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
    @enderror
</div>

@endsection
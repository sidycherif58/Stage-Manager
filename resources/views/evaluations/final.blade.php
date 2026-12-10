@extends('base')

@section('title', 'Évaluation finale')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-brand-900">Évaluation finale</h1>
        <p class="text-sm text-gray-600">{{ $enrollment->student->name }} · {{ $enrollment->program->title }}</p>
    </div>

    <form method="POST" action="{{ route('reviews.final.update', $enrollment) }}" class="brand-card max-w-3xl p-6">
        @csrf
        @method('PATCH')
        <label for="final_score" class="block text-sm font-medium">Note finale /20</label>
        <input id="final_score" name="final_score" type="number" min="0" max="20" step="0.01"
               value="{{ old('final_score', $enrollment->final_score) }}"
               class="mt-1 block w-full rounded border-gray-300">

        <label for="final_comment" class="mt-4 block text-sm font-medium">Appréciation pédagogique</label>
        <textarea id="final_comment" name="final_comment" rows="6" maxlength="5000"
                  class="mt-1 block w-full rounded border-gray-300">{{ old('final_comment', $enrollment->final_comment) }}</textarea>

        @error('final_score') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        @error('final_comment') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror

        <button class="brand-button mt-5">
            Enregistrer l’évaluation
        </button>
    </form>
@endsection

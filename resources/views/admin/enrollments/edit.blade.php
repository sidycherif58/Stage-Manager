@extends('base')

@section('title', 'Nouvelle inscription')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Nouvelle inscription</h1>
    
    <form method="POST" action="{{ route('admin.enrollments.update', $enrollment) }}">
    @csrf
    @method('PUT')

    <div class="brand-card p-6 max-w-3xl">
            @include('admin.enrollments._form')

            <div class="mt-6 flex items-center gap-4">
                <button class="brand-button">Enregistrer</button>
                <a href="{{ route('admin.enrollments.index') }}" class="text-sm hover:underline">Annuler</a>
            </div>
        </form>
    </div>
@endsection
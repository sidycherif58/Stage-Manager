@extends('base')

@section('title', 'Mon profil')

@section('content')
    <div class="mb-6">
        <p class="text-sm font-semibold uppercase tracking-wide text-rosebrand-600">Compte</p>
        <h1 class="text-2xl font-bold text-brand-900">Mon profil</h1>
    </div>

    <div class="max-w-4xl space-y-6">
        <div class="brand-card p-4 sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="brand-card p-4 sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="brand-card p-4 sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
@endsection

@extends('base')

@section('title', 'Suivi des livrables')

@section('content')
    <div class="mb-6">
        <p class="text-sm font-semibold uppercase tracking-wide text-rosebrand-600">Évaluations</p>
        <h1 class="text-2xl font-bold text-brand-900">Suivi des livrables</h1>
        <p class="mt-1 text-sm text-slate-600">Consultez les versions soumises, téléchargez les fichiers et donnez votre décision.</p>
    </div>

    @forelse ($submissions as $submission)
        <article class="brand-card mb-5 p-5">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <p class="text-sm text-gray-500">
                        {{ $submission->enrollment->student->name }}
                        · {{ $submission->enrollment->program->title }}
                        · {{ $submission->task->module->title }}
                    </p>
                    <h2 class="mt-1 text-lg font-semibold">{{ $submission->task->title }} — Version {{ $submission->version_number }}</h2>
                </div>
                <span class="rounded-full border border-brand-100 bg-brand-50 px-3 py-1 text-sm font-medium text-brand-700">
                    {{ ['en_attente' => 'En attente', 'validee' => 'Validée', 'a_corriger' => 'À corriger'][$submission->status] ?? $submission->status }}
                </span>
            </div>

            <p class="mt-2 text-sm text-gray-600">Soumis le {{ $submission->submitted_at->format('d/m/Y à H:i') }}</p>

            @if ($submission->comment)
                <div class="mt-4">
                    <h3 class="text-sm font-semibold">Commentaire du stagiaire</h3>
                    <p class="mt-1 whitespace-pre-line text-sm">{{ $submission->comment }}</p>
                </div>
            @endif

            @if ($submission->files->isNotEmpty())
                <div class="mt-4">
                    <h3 class="text-sm font-semibold">Fichiers</h3>
                    <ul class="mt-1 space-y-1 text-sm">
                        @foreach ($submission->files as $file)
                            <li>
                                <a href="{{ route('reviews.files.download', $file) }}" class="brand-link hover:underline">
                                    Télécharger {{ $file->original_name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($submission->links->isNotEmpty())
                <div class="mt-4">
                    <h3 class="text-sm font-semibold">Liens</h3>
                    <ul class="mt-1 space-y-1 text-sm">
                        @foreach ($submission->links as $link)
                            <li>
                                <span class="text-gray-600">{{ ['github' => 'GitHub', 'deploiement' => 'Déploiement', 'autre' => 'Autre'][$link->type] ?? 'Lien' }} :</span>
                                <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer" class="break-all brand-link hover:underline">{{ $link->url }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($submission->review_comment)
                <p class="mt-4 rounded bg-amber-50 p-3 text-sm text-amber-900">
                    Retour de {{ $submission->reviewer->name ?? 'l’équipe pédagogique' }} : {{ $submission->review_comment }}
                </p>
            @endif

            @if ($submission->score !== null)
                <p class="mt-3 text-sm font-medium">
                    Note : {{ $submission->score }}{{ $submission->task->max_score !== null ? ' / '.$submission->task->max_score : '' }}
                </p>
            @endif

            <form method="POST" action="{{ route('reviews.update', $submission) }}" class="mt-5 border-t pt-4">
                @csrf
                @method('PATCH')
                <label for="review-comment-{{ $submission->id }}" class="block text-sm font-medium">Commentaire de correction (obligatoire si des corrections sont demandées)</label>
                <textarea id="review-comment-{{ $submission->id }}" name="review_comment" rows="2" maxlength="5000"
                          class="mt-1 block w-full rounded border-gray-300 text-sm">{{ old('review_comment') }}</textarea>
                <label for="score-{{ $submission->id }}" class="mt-3 block text-sm font-medium">
                    Note{{ $submission->task->max_score !== null ? ' (maximum '.$submission->task->max_score.')' : ' (facultative)' }}
                </label>
                <input id="score-{{ $submission->id }}" name="score" type="number" min="0"
                       @if ($submission->task->max_score !== null) max="{{ $submission->task->max_score }}" @endif
                       step="0.01" value="{{ old('score', $submission->score) }}"
                       class="mt-1 block w-full rounded border-gray-300 text-sm">
                @error('review_comment')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                @error('score')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                @error('status')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <div class="mt-3 flex flex-wrap gap-2">
                    <button type="submit" name="status" value="validee" class="brand-button">
                        Valider le livrable
                    </button>
                    <button type="submit" name="status" value="a_corriger" class="pink-button">
                        Refuser et demander une correction
                    </button>
                </div>
            </form>
        </article>
    @empty
        <div class="brand-card p-6 text-slate-600">Aucun livrable soumis pour le moment.</div>
    @endforelse

    <div class="mt-4">
        {{ $submissions->links() }}
    </div>
@endsection

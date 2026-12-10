@extends('base')

@section('title', $task->title)

@section('content')
    <a href="{{ route('stagiaire.parcours', $enrollment) }}" class="text-sm brand-link hover:underline">
        &larr; Retour au parcours
    </a>

    @php $deadline = $enrollment->deadlineFor($task); @endphp

    <div class="brand-card p-6 mt-3 max-w-3xl">
        <p class="text-sm text-gray-500">{{ $task->module->title }}</p>
        <h1 class="text-2xl font-bold">{{ $task->title }}</h1>
        @php
            $taskStatusLabels = [
                'a_faire' => 'À faire',
                'en_cours' => 'En cours',
                'soumise' => 'Soumise',
                'a_corriger' => 'À corriger',
                'validee' => 'Validée',
                'en_retard' => 'En retard',
            ];
            $taskStatusClasses = [
                'a_faire' => 'bg-slate-100 text-slate-700',
                'en_cours' => 'bg-brand-50 text-brand-700',
                'soumise' => 'bg-amber-50 text-amber-800',
                'a_corriger' => 'bg-rosebrand-50 text-rosebrand-700',
                'validee' => 'bg-green-50 text-green-700',
                'en_retard' => 'bg-red-50 text-red-700',
            ];
        @endphp
        <div class="mt-3 flex flex-wrap items-center gap-3 text-sm">
            <span class="rounded-full px-3 py-1 font-medium {{ $taskStatusClasses[$taskStatus] }}">
                {{ $taskStatusLabels[$taskStatus] }}
            </span>
            <span class="text-slate-500">Publiée le {{ $task->created_at->format('d/m/Y') }}</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4 text-sm">
            <div>
                <p class="text-gray-500">Difficulté</p>
                <p class="font-medium">{{ \App\Models\Task::DIFFICULTIES[$task->difficulty] ?? $task->difficulty }}</p>
            </div>
            <div>
                <p class="text-gray-500">Date limite</p>
                <p class="font-medium">{{ $deadline ? $deadline->format('d/m/Y') : 'Aucune' }}</p>
            </div>
            <div>
                <p class="text-gray-500">Note maximale</p>
                <p class="font-medium">{{ $task->max_score ?? '-' }}</p>
            </div>
        </div>

        @if ($task->description)
            <h3 class="font-semibold mt-6">Description</h3>
            <p class="text-sm mt-1">{!! nl2br(e($task->description)) !!}</p>
        @endif

        @if ($task->instructions)
            <h3 class="font-semibold mt-6">Consignes</h3>
            <p class="text-sm mt-1">{!! nl2br(e($task->instructions)) !!}</p>
        @endif
        @if ($task->expected_deliverables)
            <h3 class="font-semibold mt-6">Livrables attendus</h3>
            <p class="text-sm mt-1 whitespace-pre-line">{{ $task->expected_deliverables }}</p>
        @endif
        @if ($task->evaluation_criteria)
            <h3 class="font-semibold mt-6">Critères d’évaluation</h3>
            <p class="text-sm mt-1 whitespace-pre-line">{{ $task->evaluation_criteria }}</p>
        @endif
        @if ($task->instruction_file_path)
            <a href="{{ route('stagiaire.tasks.instructions', [$enrollment, $task]) }}"
               class="brand-button mt-5">Télécharger le fichier de consigne</a>
        @endif

        <section class="mt-8 border-t pt-6">
            <h2 class="text-xl font-semibold">Soumettre mon travail</h2>
            <p class="text-sm text-gray-600 mt-1">Tu peux joindre jusqu'à 5 fichiers (10 Mo chacun), des liens et un commentaire.</p>

            @if ($errors->any())
                <div class="mt-4 rounded bg-red-50 p-4 text-sm text-red-700">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                  action="{{ route('stagiaire.submissions.store', [$enrollment, $task]) }}"
                  enctype="multipart/form-data"
                  class="mt-4 space-y-4">
                @csrf

                <div>
                    <label for="files" class="block text-sm font-medium">Fichiers (PDF, Office, OpenDocument ou images)</label>
                    <input id="files" name="files[]" type="file" multiple
                           accept=".pdf,.doc,.docx,.odt,.ppt,.pptx,.xls,.xlsx,.jpg,.jpeg,.png,.webp"
                           class="mt-1 block w-full rounded border-gray-300 text-sm">
                </div>

                <div class="grid gap-3 md:grid-cols-2">
                    @foreach ([0 => 'Lien GitHub', 1 => 'Lien de déploiement', 2 => 'Autre lien'] as $index => $label)
                        <div>
                            <label for="link-{{ $index }}" class="block text-sm font-medium">{{ $label }}</label>
                            <input id="link-{{ $index }}" name="links[{{ $index }}][url]" type="url"
                                   value="{{ old("links.$index.url") }}"
                                   placeholder="https://"
                                   class="mt-1 block w-full rounded border-gray-300 text-sm">
                            <input type="hidden" name="links[{{ $index }}][type]"
                                   value="{{ ['github', 'deploiement', 'autre'][$index] }}">
                        </div>
                    @endforeach
                </div>

                <div>
                    <label for="comment" class="block text-sm font-medium">Commentaire</label>
                    <textarea id="comment" name="comment" rows="3" maxlength="5000"
                              class="mt-1 block w-full rounded border-gray-300 text-sm">{{ old('comment') }}</textarea>
                </div>

                <button type="submit" class="brand-button">
                    Envoyer mon travail
                </button>
            </form>
        </section>

        <section class="mt-8 border-t pt-6">
            <h2 class="text-xl font-semibold">Historique des soumissions</h2>
            @forelse ($submissions as $submission)
                <article class="mt-4 rounded border p-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h3 class="font-medium">Version {{ $submission->version_number }}</h3>
                        <p class="text-sm text-gray-600">
                            {{ $submission->submitted_at->format('d/m/Y à H:i') }}
                            · {{ ['en_attente' => 'En attente', 'validee' => 'Validée', 'a_corriger' => 'À corriger'][$submission->status] ?? $submission->status }}
                        </p>
                    </div>
                    @if ($submission->review_comment)
                        <p class="mt-2 rounded bg-amber-50 p-3 text-sm text-amber-900">
                            Retour de {{ $submission->reviewer->name ?? 'l’équipe pédagogique' }} : {{ $submission->review_comment }}
                        </p>
                    @endif
                    @if ($submission->score !== null)
                        <p class="mt-2 text-sm font-medium">
                            Note : {{ $submission->score }}{{ $task->max_score !== null ? ' / '.$task->max_score : '' }}
                        </p>
                    @endif
                    @if ($submission->comment)
                        <p class="mt-2 whitespace-pre-line text-sm">{{ $submission->comment }}</p>
                    @endif
                    @if ($submission->files->isNotEmpty())
                        <ul class="mt-2 list-inside list-disc text-sm">
                            @foreach ($submission->files as $file)
                                <li>{{ $file->original_name }}</li>
                            @endforeach
                        </ul>
                    @endif
                    @if ($submission->links->isNotEmpty())
                        <ul class="mt-2 space-y-1 text-sm">
                            @foreach ($submission->links as $link)
                                <li>
                                    <span class="text-gray-600">{{ ['github' => 'GitHub', 'deploiement' => 'Déploiement', 'autre' => 'Autre'][$link->type] ?? 'Lien' }} :</span>
                                    <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer" class="break-all brand-link hover:underline">{{ $link->url }}</a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </article>
            @empty
                <p class="mt-2 text-sm text-gray-600">Aucune soumission pour cette tâche.</p>
            @endforelse
        </section>
    </div>
@endsection
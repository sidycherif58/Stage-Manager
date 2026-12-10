<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Stage Manager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-gradient-to-br from-brand-50 via-white to-rosebrand-50 text-brand-900">
    <header class="border-b-2 border-brand-300 bg-white/90">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
            <a href="{{ url('/') }}" class="inline-flex items-center rounded-xl bg-white p-2" aria-label="Stage Manager, accueil">
                <img src="{{ asset('images/stage-manager-logo.png') }}" alt="Stage Manager" class="h-10 w-auto sm:h-12">
            </a>
            <a href="{{ route('login') }}" class="rounded-xl bg-brand-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-900">
                Se connecter
            </a>
        </div>
    </header>

    <main class="mx-auto w-full max-w-7xl flex-1 px-6">
        <section class="grid items-center gap-10 py-12 sm:py-16 lg:grid-cols-2 lg:gap-16" aria-labelledby="welcome-title">
            <div>
                <p class="mb-4 inline-flex rounded-full border border-rosebrand-100 bg-rosebrand-50 px-4 py-2 text-sm font-semibold text-rosebrand-700">
                    Gestion pédagogique des stages
                </p>
                <h1 id="welcome-title" class="max-w-xl text-4xl font-bold leading-tight text-brand-900 sm:text-5xl">
                    Encadrez, suivez et valorisez chaque stage.
                </h1>
                <p class="mt-6 max-w-xl text-lg leading-relaxed text-slate-600">
                    Une plateforme simple pour accompagner les stagiaires, organiser les programmes et suivre chaque étape de leur progression.
                </p>
                <div class="mt-8">
                    <a href="{{ route('login') }}" class="inline-flex items-center rounded-xl bg-rosebrand-600 px-6 py-3 font-semibold text-white shadow-lg shadow-rosebrand-600/20 transition hover:-translate-y-0.5 hover:bg-rosebrand-700">
                        Accéder à mon espace
                    </a>
                </div>
            </div>

            <div class="relative">
                <div class="overflow-hidden rounded-3xl border-4 border-white bg-white shadow-2xl shadow-brand-900/15">
                    <img
                        src="{{ asset('images/stage-manager-training.jpg') }}"
                        alt="Un formateur accompagne un groupe de stagiaires pendant une séance."
                        class="aspect-[3/2] w-full object-cover"
                    >
                </div>
                <div class="absolute -bottom-5 left-5 right-5 rounded-2xl border border-brand-100 bg-white/95 p-4 shadow-xl backdrop-blur sm:left-auto sm:right-6 sm:max-w-sm">
                    <p class="text-sm font-bold text-brand-900">Former, accompagner, faire progresser</p>
                    <p class="mt-1 text-sm text-slate-600">Tous les acteurs du stage réunis dans un même espace.</p>
                </div>
            </div>
        </section>

        <section id="spaces" class="border-t border-brand-100 py-12 sm:py-16" aria-labelledby="spaces-title">
            <div class="mx-auto mb-8 max-w-2xl text-center">
                <p class="text-sm font-semibold uppercase tracking-wide text-rosebrand-600">Une plateforme pour chacun</p>
                <h2 id="spaces-title" class="mt-2 text-2xl font-bold text-brand-900 sm:text-3xl">
                    Les informations essentielles, au même endroit
                </h2>
            </div>

            <div class="grid gap-5 md:grid-cols-3">
                <article class="rounded-2xl border border-brand-100 bg-white p-6 shadow-lg shadow-brand-900/5">
                    <p class="text-sm font-semibold text-rosebrand-600">Pour l’administration</p>
                    <h3 class="mt-2 text-lg font-bold text-brand-900">Programmes, stagiaires et inscriptions</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Organisez les parcours et gérez les inscriptions depuis un tableau de bord centralisé.</p>
                </article>
                <article class="rounded-2xl border border-brand-100 bg-white p-6 shadow-lg shadow-brand-900/5">
                    <p class="text-sm font-semibold text-rosebrand-600">Pour les encadrants</p>
                    <h3 class="mt-2 text-lg font-bold text-brand-900">Suivi, corrections et validations</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Accompagnez les stagiaires, corrigez leurs livrables et suivez leur progression.</p>
                </article>
                <article class="rounded-2xl border border-brand-100 bg-white p-6 shadow-lg shadow-brand-900/5">
                    <p class="text-sm font-semibold text-rosebrand-600">Pour les stagiaires</p>
                    <h3 class="mt-2 text-lg font-bold text-brand-900">Tâches, livrables et progression</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Consultez les tâches attribuées, remettez votre travail et retrouvez vos retours.</p>
                </article>
            </div>
        </section>
    </main>

    <footer class="border-t-4 border-rosebrand-500 bg-brand-900 text-white">
        <div class="mx-auto grid max-w-7xl gap-8 px-6 py-10 sm:grid-cols-2 sm:items-center">
            <div class="flex items-center gap-4">
                <a href="{{ url('/') }}" class="shrink-0 rounded-xl bg-white p-2" aria-label="Retour à l’accueil Stage Manager">
                    <img src="{{ asset('images/stage-manager-logo.png') }}" alt="Stage Manager" class="h-10 w-auto">
                </a>
                <div>
                    <p class="font-bold">Stage Manager</p>
                    <p class="mt-1 text-sm text-brand-100">Accompagnement et suivi pédagogique des stages.</p>
                </div>
            </div>

            <nav aria-label="Liens de pied de page" class="flex flex-wrap gap-x-6 gap-y-3 text-sm font-medium sm:justify-end">
                <a href="{{ url('/') }}" class="text-white transition hover:text-rosebrand-100">Accueil</a>
                <a href="#spaces" class="text-white transition hover:text-rosebrand-100">Nos espaces</a>
                <a href="{{ route('login') }}" class="text-white transition hover:text-rosebrand-100">Se connecter</a>
            </nav>
        </div>
        <div class="border-t border-white/15">
            <div class="mx-auto flex max-w-7xl flex-col gap-2 px-6 py-4 text-xs text-brand-100 sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ now()->year }} Stage Manager. Tous droits réservés.</p>
                <p>Une plateforme pour apprendre, pratiquer et progresser.</p>
            </div>
        </div>
    </footer>
</body>
</html>

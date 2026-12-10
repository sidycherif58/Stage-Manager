<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Rapport de stage</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1f2937; }
        h1 { text-align: center; }
        h2 { margin-top: 22px; border-bottom: 1px solid #d1d5db; }
        .meta td { padding: 5px 10px; }
        table.modules { width: 100%; border-collapse: collapse; }
        table.modules th, table.modules td { border: 1px solid #d1d5db; padding: 7px; }
    </style>
</head>
<body>
    <h1>Rapport de suivi du stagiaire</h1>
    <table class="meta">
        <tr><td><strong>Stagiaire</strong></td><td>{{ $enrollment->student->name }}</td></tr>
        <tr><td><strong>Programme</strong></td><td>{{ $enrollment->program->title }}</td></tr>
        <tr><td><strong>Encadrant</strong></td><td>{{ $enrollment->supervisor->name ?? 'Non affecté' }}</td></tr>
        <tr><td><strong>Période</strong></td><td>{{ $enrollment->start_date->format('d/m/Y') }} — {{ $enrollment->actual_end_date?->format('d/m/Y') ?? $enrollment->expected_end_date?->format('d/m/Y') ?? 'Non définie' }}</td></tr>
        <tr><td><strong>Statut</strong></td><td>{{ \App\Models\Enrollment::STATUSES[$enrollment->status] ?? $enrollment->status }}</td></tr>
    </table>

    <h2>Progression par module</h2>
    <table class="modules">
        <thead><tr><th>Module</th><th>Tâches</th><th>Tâches validées</th><th>Note finale</th></tr></thead>
        <tbody>
            @foreach ($enrollment->program->modules as $module)
                @php
                    $tasks = $module->tasks;
                    $validated = $tasks->filter(fn ($task) => $task->submissions
                        ->where('enrollment_id', $enrollment->id)
                        ->contains('status', 'validee'))->count();
                    $scores = $tasks->flatMap(fn ($task) => $task->submissions
                        ->where('enrollment_id', $enrollment->id)
                        ->where('status', 'validee')
                        ->pluck('score')
                        ->filter(fn ($score) => $score !== null));
                @endphp
                <tr>
                    <td>{{ $module->title }}</td>
                    <td>{{ $tasks->count() }}</td>
                    <td>{{ $validated }}</td>
                    <td>{{ $scores->isNotEmpty() ? number_format($scores->avg(), 2, ',', '.') : '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2>Évaluation finale</h2>
    <p><strong>Note :</strong> {{ $enrollment->final_score !== null ? $enrollment->final_score.' / 20' : 'Non renseignée' }}</p>
    <p><strong>Appréciation :</strong> {{ $enrollment->final_comment ?: 'Aucune appréciation enregistrée.' }}</p>
</body>
</html>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Attestation de stage</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; border: 12px solid #1f2937; margin: 25px; padding: 55px; text-align: center; color: #1f2937; }
        h1 { font-size: 36px; margin-bottom: 45px; }
        .name { font-size: 28px; font-weight: bold; margin: 30px 0; }
        .program { font-size: 20px; }
        .date { margin-top: 45px; }
    </style>
</head>
<body>
    <h1>Attestation de stage</h1>
    <p>Le présent document atteste que</p>
    <p class="name">{{ $enrollment->student->name }}</p>
    <p>a suivi avec succès le programme</p>
    <p class="program">{{ $enrollment->program->title }}</p>
    @if ($enrollment->actual_end_date)
        <p class="date">Du {{ $enrollment->start_date->format('d/m/Y') }} au {{ $enrollment->actual_end_date->format('d/m/Y') }}</p>
    @endif
    @if ($enrollment->final_score !== null)
        <p>Évaluation finale : {{ $enrollment->final_score }} / 20</p>
    @endif
    <p class="date">Délivrée le {{ now()->format('d/m/Y') }}</p>
</body>
</html>

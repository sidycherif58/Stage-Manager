<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Program;
use App\Models\User;
use App\Support\EnrollmentProgressCalculator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EnrollmentController extends Controller
{
    public function index(Request $request, EnrollmentProgressCalculator $progressCalculator)
    {
        $enrollments = Enrollment::with(['student', 'program', 'supervisor', 'tasks', 'submissions'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->program, fn ($q, $p) => $q->where('program_id', $p))
            ->when($request->search, function ($q, $s) {
                $q->whereHas('student', fn ($q) => $q->where('name', 'like', "%{$s}%"));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        foreach ($enrollments as $enrollment) {
            $progressCalculator->annotate($enrollment);
        }

        $programs = Program::orderBy('title')->get();

        return view('admin.enrollments.index', compact('enrollments', 'programs'));
    }

    public function create(Request $request)
    {
        $enrollment = new Enrollment([
            'student_id' => $request->student,
            'start_date' => now(),
            'status'     => 'en_cours',
        ]);

        return view('admin.enrollments.create', array_merge(
            compact('enrollment'),
            $this->lists()
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id'        => ['required', Rule::exists('users', 'id')->where('role', 'stagiaire')],
            'program_id'        => ['required', 'exists:programs,id'],
            'supervisor_id'     => ['nullable', Rule::exists('users', 'id')->where('role', 'encadrant')],
            'start_date'        => ['required', 'date'],
            'expected_end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'notes'             => ['nullable', 'string'],
        ]);

        // Un stagiaire ne peut pas suivre deux fois le même programme en même temps
        $existe = Enrollment::where('student_id', $data['student_id'])
            ->where('program_id', $data['program_id'])
            ->where('status', 'en_cours')
            ->exists();

        if ($existe) {
            return back()->withInput()
                ->withErrors(['program_id' => 'Ce stagiaire a déjà une inscription en cours à ce programme.']);
        }

        $program = Program::findOrFail($data['program_id']);

        // Date de fin prévue : calculée à partir de la durée du programme si elle est vide
        if (empty($data['expected_end_date'])) {
            $data['expected_end_date'] = $this->computeEndDate($program, $data['start_date']);
        }

        $data['status'] = 'en_cours';

        $enrollment = Enrollment::create($data);
        $enrollment->tasks()->sync($program->tasks()->pluck('tasks.id')->all());

        return redirect()->route('admin.enrollments.index')
            ->with('success', 'Inscription créée.');
    }

    public function edit(Enrollment $enrollment)
    {
        $enrollment->load(['student', 'program']);

        return view('admin.enrollments.edit', array_merge(
            compact('enrollment'),
            $this->lists()
        ));
    }

    public function update(Request $request, Enrollment $enrollment)
    {
        $data = $request->validate([
            'supervisor_id'     => ['nullable', Rule::exists('users', 'id')->where('role', 'encadrant')],
            'start_date'        => ['required', 'date'],
            'expected_end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'actual_end_date'   => ['nullable', 'date'],
            'status'            => ['required', Rule::in(array_keys(Enrollment::STATUSES))],
            'notes'             => ['nullable', 'string'],
        ]);

        // Terminée ou abandonnée sans date de fin réelle : on met la date du jour
        if ($data['status'] !== 'en_cours' && empty($data['actual_end_date'])) {
            $data['actual_end_date'] = now()->toDateString();
        }

        // Retour à « en cours » : pas de date de fin réelle
        if ($data['status'] === 'en_cours') {
            $data['actual_end_date'] = null;
        }

        $enrollment->update($data);

        return redirect()->route('admin.enrollments.index')
            ->with('success', 'Inscription modifiée.');
    }

    private function lists(): array
    {
        return [
            'students'    => User::where('role', 'stagiaire')->orderBy('name')->get(),
            'programs'    => Program::where('status', 'actif')->orderBy('title')->get(),
            'supervisors' => User::where('role', 'encadrant')->orderBy('name')->get(),
        ];
    }

    private function computeEndDate(Program $program, string $start): string
    {
        $date = Carbon::parse($start);

        return match ($program->duration_unit) {
            'jours'    => $date->addDays($program->duration_value),
            'semaines' => $date->addWeeks($program->duration_value),
            'mois'     => $date->addMonths($program->duration_value),
            default    => $date,
         };
    }
}
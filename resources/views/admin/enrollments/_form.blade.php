<div class="space-y-5">

    @if ($enrollment->exists)
        <div class="p-3 bg-gray-50 rounded text-sm">
            <p><strong>Stagiaire :</strong> {{ $enrollment->student->name }}</p>
            <p><strong>Programme :</strong> {{ $enrollment->program->title }}</p>
        </div>
    @else
        <div>
            <label for="student_id" class="block text-sm font-medium">Stagiaire</label>
            <select id="student_id" name="student_id" required class="mt-1 block w-full border-gray-300 rounded-md">
                <option value="">-- Choisir --</option>
                @foreach ($students as $s)
                    <option value="{{ $s->id }}" @selected(old('student_id', $enrollment->student_id) == $s->id)>{{ $s->name }}</option>
                @endforeach
            </select>
            @error('student_id')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="program_id" class="block text-sm font-medium">Programme</label>
            <select id="program_id" name="program_id" required class="mt-1 block w-full border-gray-300 rounded-md">
                <option value="">-- Choisir --</option>
                @foreach ($programs as $p)
                    <option value="{{ $p->id }}" @selected(old('program_id', $enrollment->program_id) == $p->id)>
                        {{ $p->title }} ({{ $p->duration_value }} {{ $p->duration_unit }})
                    </option>
                @endforeach
            </select>
            @error('program_id')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>
    @endif

    <div>
        <label for="supervisor_id" class="block text-sm font-medium">Encadrant</label>
        <select id="supervisor_id" name="supervisor_id" class="mt-1 block w-full border-gray-300 rounded-md">
            <option value="">-- Aucun --</option>
            @foreach ($supervisors as $sup)
                <option value="{{ $sup->id }}" @selected(old('supervisor_id', $enrollment->supervisor_id) == $sup->id)>{{ $sup->name }}</option>
            @endforeach
        </select>
        @error('supervisor_id')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label for="start_date" class="block text-sm font-medium">Date de début</label>
            <input id="start_date" name="start_date" type="date" required
                   value="{{ old('start_date', $enrollment->start_date?->format('Y-m-d')) }}"
                   class="mt-1 block w-full border-gray-300 rounded-md">
            @error('start_date')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="expected_end_date" class="block text-sm font-medium">Date de fin prévue</label>
            <input id="expected_end_date" name="expected_end_date" type="date"
                   value="{{ old('expected_end_date', $enrollment->expected_end_date?->format('Y-m-d')) }}"
                   class="mt-1 block w-full border-gray-300 rounded-md">
            <p class="text-xs text-gray-500 mt-1">Laisse vide pour la calculer avec la durée du programme.</p>
            @error('expected_end_date')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>

    @if ($enrollment->exists)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="status" class="block text-sm font-medium">Statut</label>
                <select id="status" name="status" required class="mt-1 block w-full border-gray-300 rounded-md">
                    @foreach (\App\Models\Enrollment::STATUSES as $key => $label)
                        <option value="{{ $key }}" @selected(old('status', $enrollment->status) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="actual_end_date" class="block text-sm font-medium">Date de fin réelle</label>
                <input id="actual_end_date" name="actual_end_date" type="date"
                       value="{{ old('actual_end_date', $enrollment->actual_end_date?->format('Y-m-d')) }}"
                       class="mt-1 block w-full border-gray-300 rounded-md">
                <p class="text-xs text-gray-500 mt-1">Remplie automatiquement si l'inscription est terminée ou abandonnée.</p>
            </div>
        </div>
    @endif

    <div>
        <label for="notes" class="block text-sm font-medium">Observations</label>
        <textarea id="notes" name="notes" rows="3"
                  class="mt-1 block w-full border-gray-300 rounded-md">{{ old('notes', $enrollment->notes) }}</textarea>
    </div>

</div>
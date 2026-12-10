<div class="space-y-5">

    <div>
        <label for="title" class="block text-sm font-medium">Titre de la tâche</label>
        <input id="title" name="title" type="text" required
               value="{{ old('title', $task->title) }}"
               class="mt-1 block w-full border-gray-300 rounded-md">
        @error('title')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label for="difficulty" class="block text-sm font-medium">Difficulté</label>
            <select id="difficulty" name="difficulty" required class="mt-1 block w-full border-gray-300 rounded-md">
                @foreach (\App\Models\Task::DIFFICULTIES as $key => $label)
                    <option value="{{ $key }}" @selected(old('difficulty', $task->difficulty) === $key)>{{ $label }}</option>
                @endforeach
            </select>
            @error('difficulty')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="deadline_offset_days" class="block text-sm font-medium">Délai (jours après le début)</label>
            <input id="deadline_offset_days" name="deadline_offset_days" type="number" min="0"
                   value="{{ old('deadline_offset_days', $task->deadline_offset_days) }}"
                   class="mt-1 block w-full border-gray-300 rounded-md">
            @error('deadline_offset_days')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="max_score" class="block text-sm font-medium">Note maximale</label>
            <input id="max_score" name="max_score" type="number" min="1"
                   value="{{ old('max_score', $task->max_score) }}"
                   class="mt-1 block w-full border-gray-300 rounded-md">
            @error('max_score')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="description" class="block text-sm font-medium">Description</label>
        <textarea id="description" name="description" rows="3"
                  class="mt-1 block w-full border-gray-300 rounded-md">{{ old('description', $task->description) }}</textarea>
    </div>

    <div>
        <label for="instructions" class="block text-sm font-medium">Instructions / consignes</label>
        <textarea id="instructions" name="instructions" rows="5"
                  class="mt-1 block w-full border-gray-300 rounded-md">{{ old('instructions', $task->instructions) }}</textarea>
    </div>

    <div>
        <label for="expected_deliverables" class="block text-sm font-medium">Livrables attendus</label>
        <textarea id="expected_deliverables" name="expected_deliverables" rows="3" maxlength="10000"
                  class="mt-1 block w-full border-gray-300 rounded-md">{{ old('expected_deliverables', $task->expected_deliverables) }}</textarea>
        @error('expected_deliverables') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="evaluation_criteria" class="block text-sm font-medium">Critères d’évaluation</label>
        <textarea id="evaluation_criteria" name="evaluation_criteria" rows="3" maxlength="10000"
                  class="mt-1 block w-full border-gray-300 rounded-md">{{ old('evaluation_criteria', $task->evaluation_criteria) }}</textarea>
        @error('evaluation_criteria') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="instruction_file" class="block text-sm font-medium">Fichier de consigne (facultatif)</label>
        <input id="instruction_file" name="instruction_file" type="file" accept=".pdf,.doc,.docx,.odt,.ppt,.pptx,.xls,.xlsx,.jpg,.jpeg,.png,.webp"
               class="mt-1 block w-full rounded-md border-gray-300 text-sm">
        <p class="mt-1 text-xs text-slate-500">PDF, documents Office ou image, 10 Mo maximum.</p>
        @error('instruction_file') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        @if ($task->instruction_file_path)
            <p class="mt-2 text-sm text-slate-600">Fichier actuel : {{ $task->instruction_file_name }}</p>
            <label class="mt-2 inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="remove_instruction_file" value="1" class="rounded border-slate-300 text-brand-600">
                Supprimer le fichier actuel
            </label>
        @endif
    </div>

</div>
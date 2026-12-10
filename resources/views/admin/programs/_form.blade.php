<div class="space-y-5 rounded-xl border border-brand-100 bg-brand-50/50 p-5">

    <div>
        <label for="title" class="block text-sm font-medium">Titre du programme</label>
        <input id="title" name="title" type="text" required value="{{ old('title', $program->title) }}"
               class="mt-1 block w-full border-gray-300 rounded-md">
        @error('title')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label for="domain" class="block text-sm font-medium">Domaine</label>
            <select id="domain" name="domain" required class="mt-1 block w-full border-gray-300 rounded-md">
                <option value="">-- Choisir --</option>
                @foreach (\App\Models\Program::DOMAINS as $key => $label)
                    <option value="{{ $key }}" @selected(old('domain', $program->domain) === $key)>{{ $label }}</option>
                @endforeach
            </select>
            @error('domain')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="level" class="block text-sm font-medium">Niveau</label>
            <select id="level" name="level" required class="mt-1 block w-full border-gray-300 rounded-md">
                @foreach (\App\Models\Program::LEVELS as $key => $label)
                    <option value="{{ $key }}" @selected(old('level', $program->level) === $key)>{{ $label }}</option>
                @endforeach
            </select>
            @error('level')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="status" class="block text-sm font-medium">Statut</label>
            <select id="status" name="status" required class="mt-1 block w-full border-gray-300 rounded-md">
                @foreach (\App\Models\Program::STATUSES as $key => $label)
                    <option value="{{ $key }}" @selected(old('status', $program->status) === $key)>{{ $label }}</option>
                @endforeach
            </select>
            @error('status')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label for="duration_value" class="block text-sm font-medium">Durée</label>
            <input id="duration_value" name="duration_value" type="number" min="1" required
                   value="{{ old('duration_value', $program->duration_value) }}"
                   class="mt-1 block w-full border-gray-300 rounded-md">
            @error('duration_value')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="duration_unit" class="block text-sm font-medium">Unité</label>
            <select id="duration_unit" name="duration_unit" required class="mt-1 block w-full border-gray-300 rounded-md">
                @foreach (\App\Models\Program::DURATION_UNITS as $unit)
                    <option value="{{ $unit }}" @selected(old('duration_unit', $program->duration_unit) === $unit)>{{ ucfirst($unit) }}</option>
                @endforeach
            </select>
            @error('duration_unit')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="description" class="block text-sm font-medium">Description</label>
        <textarea id="description" name="description" rows="3"
                  class="mt-1 block w-full border-gray-300 rounded-md">{{ old('description', $program->description) }}</textarea>
    </div>

    <div>
        <label for="objectives" class="block text-sm font-medium">Objectifs pédagogiques</label>
        <textarea id="objectives" name="objectives" rows="3"
                  class="mt-1 block w-full border-gray-300 rounded-md">{{ old('objectives', $program->objectives) }}</textarea>
    </div>

    <div>
        <label for="prerequisites" class="block text-sm font-medium">Prérequis</label>
        <textarea id="prerequisites" name="prerequisites" rows="2"
                  class="mt-1 block w-full border-gray-300 rounded-md">{{ old('prerequisites', $program->prerequisites) }}</textarea>
    </div>

    <div>
        <label for="tools" class="block text-sm font-medium">Technologies / outils utilisés</label>
        <textarea id="tools" name="tools" rows="2"
                  class="mt-1 block w-full border-gray-300 rounded-md">{{ old('tools', $program->tools) }}</textarea>
    </div>

</div>
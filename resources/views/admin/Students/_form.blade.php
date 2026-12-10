<div class="space-y-5">
    <div>
        <label for="name" class="block text-sm font-medium">Nom complet</label>
        <input id="name" name="name" type="text" required maxlength="255"
               value="{{ old('name', $student->name) }}"
               class="mt-1 block w-full rounded-md border-gray-300">
        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="email" class="block text-sm font-medium">Adresse e-mail</label>
        <input id="email" name="email" type="email" required maxlength="255"
               value="{{ old('email', $student->email) }}"
               class="mt-1 block w-full rounded-md border-gray-300">
        @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        <div>
            <label for="phone" class="block text-sm font-medium">Téléphone</label>
            <input id="phone" name="phone" type="text" maxlength="30"
                   value="{{ old('phone', $student->phone) }}"
                   class="mt-1 block w-full rounded-md border-gray-300">
        </div>
        <div>
            <label for="institution" class="block text-sm font-medium">Établissement</label>
            <input id="institution" name="institution" type="text" maxlength="255"
                   value="{{ old('institution', $student->institution) }}"
                   class="mt-1 block w-full rounded-md border-gray-300">
        </div>
    </div>

    <div>
        <label for="study_level" class="block text-sm font-medium">Niveau d’étude</label>
        <input id="study_level" name="study_level" type="text" maxlength="255"
               value="{{ old('study_level', $student->study_level) }}"
               class="mt-1 block w-full rounded-md border-gray-300">
    </div>
</div>

<div class="space-y-5">

    <div>
        <label for="title" class="block text-sm font-medium">Titre du module</label>
        <input type="text" name="title" id="title" required
        value="{{ old('title', $module->title ?? '') }}" class="w-full mt-1 block border-gray-300 rounded-md">
        @error('title')
            <p class="text-sm text-red-500 text-sm">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label for="duration_days" class="block text-sm font-medium">Durée estimation (en jours )</label>
        <input type="number" min="1" name="duration_days" id="duration_days"
        value="{{ old('duration_days', $module->duration_days ?? '') }}" class="w-full mt-1 block border-gray-300 rounded-md">
        @error('duration_days')
            <p class="text-sm text-red-500 text-sm">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label for="description" class="block text-sm font-medium">Description</label>
        <textarea name="description" id="description" rows="3" class="w-full mt-1 block border-gray-300 rounded-md">{{ old('description', $module->description ?? '') }}</textarea>
        @error('description')
            <p class="text-sm text-red-500 text-sm">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label for="objectives" class="block text-sm font-medium">Objectifs pédagogiques</label>
        <textarea name="objectives" id="objectives" rows="3" class="w-full mt-1 block border-gray-300 rounded-md">{{ old('objectives', $module->objectives ?? '') }}</textarea>
        @error('objectives')
            <p class="text-sm text-red-500 text-sm">{{ $message }}</p>
        @enderror
    </div>

</div>
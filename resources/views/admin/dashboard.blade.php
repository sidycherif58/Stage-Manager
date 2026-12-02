

<div class="bg-white p-6 rounded shadow">
    Bienvenue, {{ auth()->user()->name }}.
    <div class="mt-4">

        <a href="{{ route('admin.programs.index') }}" class="text-indigo-600 hover:underline">
            Gérer les programmes
        </a>
        
    </div>
</div>


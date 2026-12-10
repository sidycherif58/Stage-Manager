<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('task_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('task_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['enrollment_id', 'task_id']);
        });

        DB::table('task_assignments')->insertUsing(
            ['enrollment_id', 'task_id', 'created_at', 'updated_at'],
            DB::table('enrollments')
                ->join('program_modules', 'program_modules.program_id', '=', 'enrollments.program_id')
                ->join('tasks', 'tasks.program_module_id', '=', 'program_modules.id')
                ->selectRaw('enrollments.id, tasks.id, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP')
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('task_assignments');
    }
};

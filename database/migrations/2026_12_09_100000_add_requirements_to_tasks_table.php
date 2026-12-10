<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->text('expected_deliverables')->nullable();
            $table->text('evaluation_criteria')->nullable();
            $table->string('instruction_file_path')->nullable();
            $table->string('instruction_file_name')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn([
                'expected_deliverables',
                'evaluation_criteria',
                'instruction_file_path',
                'instruction_file_name',
            ]);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('enrollment_id')->constrained()->cascadeOnDelete();
    $table->foreignId('task_id')->constrained()->cascadeOnDelete();
    $table->unsignedInteger('version_number');
    $table->string('status')->default('en_attente');
    $table->text('comment')->nullable();
    $table->timestamp('submitted_at')->useCurrent();
    $table->timestamp('validated_at')->nullable();
    $table->timestamps();

    $table->unique(
        ['enrollment_id', 'task_id', 'version_number'],
        'submissions_enrollment_task_version_unique'
    );
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};

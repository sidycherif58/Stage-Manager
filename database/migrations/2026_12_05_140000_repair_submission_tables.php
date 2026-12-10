<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $requiredColumns = [
            'submissions' => ['enrollment_id', 'task_id', 'version_number', 'status', 'comment', 'submitted_at', 'validated_at'],
            'submission_files' => ['submission_id', 'original_name', 'file_path', 'mime_type', 'file_size'],
            'submission_links' => ['submission_id', 'type', 'url'],
        ];

        $schemaIsComplete = true;
        foreach ($requiredColumns as $table => $columns) {
            if (! Schema::hasTable($table)) {
                $schemaIsComplete = false;
                break;
            }

            foreach ($columns as $column) {
                if (! Schema::hasColumn($table, $column)) {
                    $schemaIsComplete = false;
                    break 2;
                }
            }
        }

        if ($schemaIsComplete) {
            return;
        }

        foreach (array_keys($requiredColumns) as $table) {
            if (Schema::hasTable($table) && DB::table($table)->exists()) {
                throw new RuntimeException(
                    "La table {$table} contient des données, sa réparation automatique est annulée pour éviter toute perte."
                );
            }
        }

        Schema::dropIfExists('submission_files');
        Schema::dropIfExists('submission_links');
        Schema::dropIfExists('submissions');

        Schema::create('submissions', function (Blueprint $table): void {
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

        Schema::create('submission_files', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('submission_id')->constrained()->cascadeOnDelete();
            $table->string('original_name');
            $table->string('file_path');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size');
            $table->timestamps();
        });

        Schema::create('submission_links', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('submission_id')->constrained()->cascadeOnDelete();
            $table->string('type')->default('autre');
            $table->string('url');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Rolling this repair back would restore a schema that cannot store submissions.
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('export_reports', function (Blueprint $table): void {
            $table->uuid('export_id')->primary();
            $table->foreignUuid('session_id')->constrained('test_sessions', 'session_id');
            $table->foreignUuid('exported_by')->constrained('users', 'user_id');
            $table->enum('export_format', ['txt', 'csv']);
            $table->enum('export_method', ['download', 'clipboard']);
            $table->integer('record_count');
            $table->text('file_content');
            $table->timestamp('generated_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('export_reports');
    }
};

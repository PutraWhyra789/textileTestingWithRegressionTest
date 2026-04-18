<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('test_histories', function (Blueprint $table): void {
            $table->uuid('history_id')->primary();
            $table->foreignUuid('session_id')->constrained('test_sessions', 'session_id');
            $table->foreignUuid('result_id')->constrained('test_results', 'result_id');
            $table->foreignUuid('evaluation_id')->constrained('pass_fail_evaluations', 'evaluation_id');
            $table->integer('sequence_no');
            $table->boolean('is_deleted')->default(false);
            $table->timestamp('recorded_at')->useCurrent();
            $table->index(['session_id', 'sequence_no']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('test_histories');
    }
};

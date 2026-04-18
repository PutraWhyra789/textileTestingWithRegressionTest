<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pass_fail_evaluations', function (Blueprint $table): void {
            $table->uuid('evaluation_id')->primary();
            $table->foreignUuid('result_id')->unique()->constrained('test_results', 'result_id');
            $table->foreignUuid('spec_id')->nullable()->constrained('specification_targets', 'spec_id');
            $table->enum('status', ['PASS', 'FAIL', 'NO_TARGET_SPECIFICATION']);
            $table->timestamp('evaluated_at')->useCurrent();
            $table->boolean('is_locked')->default(true);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pass_fail_evaluations');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('test_results', function (Blueprint $table): void {
            $table->uuid('result_id')->primary();
            $table->foreignUuid('param_id')->constrained('test_parameters', 'param_id');
            $table->foreignUuid('session_id')->constrained('test_sessions', 'session_id');
            $table->decimal('ap_value_mms', 10, 2);
            $table->string('formula_used', 50);
            $table->text('formula_substitution');
            $table->foreignUuid('classification_id')->constrained('fabric_classifications', 'classification_id');
            $table->timestamp('calculated_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('test_results');
    }
};

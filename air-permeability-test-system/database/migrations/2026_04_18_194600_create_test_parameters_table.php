<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('test_parameters', function (Blueprint $table): void {
            $table->uuid('param_id')->primary();
            $table->foreignUuid('session_id')->constrained('test_sessions', 'session_id');
            $table->foreignUuid('created_by')->constrained('users', 'user_id');
            $table->string('sample_name', 150);
            $table->decimal('test_area_cm2', 10, 4);
            $table->decimal('pressure_pa', 10, 4);
            $table->decimal('airflow_rate', 10, 4);
            $table->enum('airflow_unit', ['mm_per_s', 'l_per_min', 'ml_per_s']);
            $table->decimal('airflow_converted_mls', 10, 4);
            $table->boolean('default_area_applied')->default(false);
            $table->boolean('default_pressure_applied')->default(false);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('test_parameters');
    }
};

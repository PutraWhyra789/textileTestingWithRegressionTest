<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('specification_targets', function (Blueprint $table): void {
            $table->uuid('spec_id')->primary();
            $table->foreignUuid('result_id')->unique()->constrained('test_results', 'result_id');
            $table->foreignUuid('set_by')->constrained('users', 'user_id');
            $table->string('standard_ref', 50)->default('ISO 9237');
            $table->decimal('min_value_mms', 10, 2)->nullable();
            $table->decimal('max_value_mms', 10, 2)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('specification_targets');
    }
};

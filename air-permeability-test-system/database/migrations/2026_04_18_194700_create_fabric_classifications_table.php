<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fabric_classifications', function (Blueprint $table): void {
            $table->uuid('classification_id')->primary();
            $table->enum('label', ['very_dense', 'dense', 'medium', 'open', 'very_open'])->unique();
            $table->decimal('ap_range_min', 10, 2);
            $table->decimal('ap_range_max', 10, 2);
            $table->string('display_color', 7)->default('#000000');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fabric_classifications');
    }
};

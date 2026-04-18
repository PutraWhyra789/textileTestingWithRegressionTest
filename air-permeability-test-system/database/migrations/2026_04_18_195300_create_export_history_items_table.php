<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('export_history_items', function (Blueprint $table): void {
            $table->uuid('export_item_id')->primary();
            $table->foreignUuid('export_id')->constrained('export_reports', 'export_id');
            $table->foreignUuid('history_id')->constrained('test_histories', 'history_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('export_history_items');
    }
};

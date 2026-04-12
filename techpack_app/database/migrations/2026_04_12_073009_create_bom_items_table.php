<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bom_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tech_pack_id');
            $table->string('item_code', 100);
            $table->string('material_name', 255);
            $table->decimal('quantity', 10, 3);
            $table->string('unit', 20);
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->foreign('tech_pack_id')
                ->references('id')
                ->on('tech_packs')
                ->onDelete('cascade');

            $table->index('tech_pack_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bom_items');
    }
};
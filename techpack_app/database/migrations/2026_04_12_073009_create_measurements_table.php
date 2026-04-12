<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('measurements', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tech_pack_id');
            $table->string('size_label', 10);
            $table->decimal('chest', 6, 2)->nullable();
            $table->decimal('waist', 6, 2)->nullable();
            $table->decimal('hip', 6, 2)->nullable();
            $table->string('unit', 10)->default('cm');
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
        Schema::dropIfExists('measurements');
    }
};
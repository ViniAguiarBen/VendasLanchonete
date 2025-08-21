<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Remover a foreign key constraint
            $table->dropForeign(['category_id']);

            // Remover a coluna category_id
            $table->dropColumn('category_id');

            // Adicionar a nova coluna category como string
            $table->string('category')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Remover a coluna category
            $table->dropColumn('category');

            // Recriar a coluna category_id
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
        });
    }
};

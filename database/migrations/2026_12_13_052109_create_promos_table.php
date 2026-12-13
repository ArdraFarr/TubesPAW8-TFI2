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
        Schema::create('promos', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('slug', 170)->unique();
            $table->enum('type', ['ticket', 'promo'])->default('promo');
            $table->text('description')->nullable();
            $table->string('badge_text', 60)->nullable();
            $table->decimal('original_price', 12, 2)->default(0);
            $table->decimal('promo_price', 12, 2)->nullable();
            $table->unsignedInteger('discount_percent')->nullable();
            $table->unsignedInteger('quota')->nullable();
            $table->date('valid_from')->nullable();
            $table->date('valid_until')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promos');
    }
};
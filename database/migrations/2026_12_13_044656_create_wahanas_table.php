<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('wahanas')) {
            Schema::create('wahanas', function (Blueprint $table) {
                $table->id();
                $table->string('judul');
                $table->string('tagline')->nullable();
                $table->text('deskripsi');
                $table->string('foto')->nullable();
                $table->string('tags')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('wahanas');
    }
};
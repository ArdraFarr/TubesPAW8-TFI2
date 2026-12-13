<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('promos', function (Blueprint $table) {
            if (!Schema::hasColumn('promos', 'type')) {
                $table->string('type', 20)->default('ticket')->after('id');
            }
            if (!Schema::hasColumn('promos', 'badge_text')) {
                $table->string('badge_text', 100)->nullable()->after('title');
            }
            if (!Schema::hasColumn('promos', 'original_price')) {
                $table->decimal('original_price', 12, 2)->default(0)->after('badge_text');
            }
            if (!Schema::hasColumn('promos', 'promo_price')) {
                $table->decimal('promo_price', 12, 2)->nullable()->after('original_price');
            }
            if (!Schema::hasColumn('promos', 'discount_percent')) {
                $table->unsignedTinyInteger('discount_percent')->nullable()->after('promo_price');
            }
            if (!Schema::hasColumn('promos', 'quota')) {
                $table->unsignedInteger('quota')->nullable()->after('discount_percent');
            }
            if (!Schema::hasColumn('promos', 'valid_from')) {
                $table->date('valid_from')->nullable()->after('quota');
            }
            if (!Schema::hasColumn('promos', 'valid_until')) {
                $table->date('valid_until')->nullable()->after('valid_from');
            }
            if (!Schema::hasColumn('promos', 'description')) {
                $table->text('description')->nullable()->after('valid_until');
            }
            if (!Schema::hasColumn('promos', 'image')) {
                $table->string('image')->nullable()->after('description');
            }
            if (!Schema::hasColumn('promos', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('image');
            }
        });
    }

    public function down(): void
    {
        Schema::table('promos', function (Blueprint $table) {
            $columns = [
                'type',
                'badge_text',
                'original_price',
                'promo_price',
                'discount_percent',
                'quota',
                'valid_from',
                'valid_until',
                'description',
                'image',
                'is_active',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('promos', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
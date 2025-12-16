<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            if (!Schema::hasColumn('cars', 'fuel_type')) {
                $table->string('fuel_type')->nullable()->after('type');
            }
            if (!Schema::hasColumn('cars', 'seats')) {
                $table->integer('seats')->nullable()->after('fuel_type');
            }
            if (!Schema::hasColumn('cars', 'transmission')) {
                $table->string('transmission')->nullable()->after('seats');
            }
            if (!Schema::hasColumn('cars', 'location')) {
                $table->string('location')->nullable()->after('transmission');
            }
            if (!Schema::hasColumn('cars', 'image')) {
                $table->string('image')->nullable()->after('location');
            }
            if (!Schema::hasColumn('cars', 'maintenance')) {
                $table->boolean('maintenance')->default(false)->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            foreach (['fuel_type','seats','transmission','location','image','maintenance'] as $col) {
                if (Schema::hasColumn('cars', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};

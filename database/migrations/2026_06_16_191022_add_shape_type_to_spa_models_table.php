<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('spa_models', function (Blueprint $table) {
            $table->string('shape_type')->default('rectangle')->after('corner_radius');
        });
    }

    public function down(): void
    {
        Schema::table('spa_models', function (Blueprint $table) {
            $table->dropColumn('shape_type');
        });
    }
};

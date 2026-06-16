<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('svg_designs', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->unsignedInteger('width');
            $table->unsignedInteger('height');
            $table->unsignedInteger('corner_radius')->default(0);
            $table->string('color');
            $table->string('shape_type')->default('rectangle');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('svg_designs');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cursos', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('cover');
            $table->text('contenido');
            $table->string('didactic_material');
            $table->string('robotics_kit');
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('cursos');
    }
};

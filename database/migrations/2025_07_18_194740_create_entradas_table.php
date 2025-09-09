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
        Schema::create('entradas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');//>aqui creo el campo que seria la llave foranea
            $table->string('titulo', 50);
            $table->string('imagen', 20);
            $table->string('tag', 20);
            $table->text('contenido');
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');  //> con este linea conecto las tabla user con la tabla entrada
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('entradas');
    }
};

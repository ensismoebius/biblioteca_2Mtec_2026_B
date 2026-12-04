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
        Schema::create('RESERVAS', function (Blueprint $table) {
            $table->increments('RSVCODIGO');
            $table->unsignedInteger('RSVLIVRO');
            $table->unsignedInteger('RSVUSUARIO');
            $table->date('RSVDATA')->useCurrent();
            $table->string('status')->default('pendente');
            $table->foreign('RSVLIVRO')
                ->references('LVRCODIGO')
                ->on('LIVROS')
                ->onDelete('cascade');

            $table->foreign('RSVUSUARIO')
                ->references('USRCODIGO')
                ->on('USUARIOS')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('RESERVAS');
    }
};

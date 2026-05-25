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
        Schema::create('favoritos', function (Blueprint $table) {
            $table->id();
            // Conexión con el usuario dueño del favorito
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('tipo'); // Guardará 'personaje' o 'planeta'
            $table->string('nombre'); // Nombre del personaje o planeta
            $table->string('imagen')->nullable(); // URL de la foto (fundamental para los personajes)
            $table->text('notas')->nullable(); // Espacio opcional por si quieren escribir una Nota Jedi externa
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('favoritos');
    }
};

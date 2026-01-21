<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rendezvous', function (Blueprint $table) {
    $table->id();

    $table->foreignId('patient_id')
        ->constrained('users')
        ->onDelete('cascade');

    // null au départ (quand le patient demande)
    $table->foreignId('secretaire_id')
        ->nullable()
        ->constrained('users')
        ->onDelete('cascade');

    $table->date('date_rendezvous');
    $table->time('heure_rendezvous');
    $table->string('motif')->nullable();

    // demandé | validé | refusé
    $table->enum('statut', ['demandé', 'validé', 'refusé'])
        ->default('demandé');

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rendezvous');
    }
};

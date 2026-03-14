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
        Schema::create('membres', function (Blueprint $table) {
            $table->bigIncrements('id');

            // Numéro unique d'identification du membre (ex: MBR-2025-0001)
            $table->string('numero_membre')->unique();

            // Lien optionnel vers le compte utilisateur du membre
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('cascade');

            // Informations personnelles
            $table->string('nom');
            $table->string('prenom');
            $table->string('telephone');
            $table->text('adresse')->nullable();
            $table->string('piece_identite')->nullable();
            $table->date('date_naissance')->nullable();
            $table->enum('genre', ['M', 'F'])->default('M');

            // Statut du membre dans le système
            $table->enum('statut', ['actif', 'suspendu', 'cloture'])->default('actif');

            // Agent responsable du suivi de ce membre
            $table->foreignId('agent_id')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null');

            // Photo de profil du membre (chemin du fichier)
            $table->string('photo')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('membres');
    }
};

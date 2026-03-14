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
        Schema::create('prets', function (Blueprint $table) {
            $table->bigIncrements('id');

            // Référence unique du prêt (ex: PRE-2025-0001)
            $table->string('reference')->unique();

            // ——— Relations ———
            $table->foreignId('membre_id')
                  ->constrained('membres')
                  ->restrictOnDelete();         // on ne supprime pas un membre endetté

            $table->foreignId('produit_id')
                  ->constrained('produits_financiers')
                  ->restrictOnDelete();

            $table->foreignId('agent_id')
                  ->constrained('users')
                  ->restrictOnDelete();

            // ——— Montants ———
            $table->decimal('montant_demande', 15, 2);
            $table->decimal('montant_approuve', 15, 2)->nullable();

            // ——— Durée & taux ———
            $table->integer('duree_mois');
            $table->decimal('taux_interet', 5, 2);         // copie du taux au moment de l'octroi

            // ——— Dates du cycle de vie ———
            $table->date('date_demande');
            $table->date('date_approbation')->nullable();
            $table->date('date_decaissement')->nullable();
            $table->date('date_echeance_finale')->nullable();

            // ——— Motifs ———
            $table->text('motif')->nullable();              // raison de la demande
            $table->text('motif_rejet')->nullable();        // motif en cas de rejet

            // ——— Statut du prêt ———
            $table->enum('statut', [
                'en_attente',       // soumis, en attente de traitement
                'en_instruction',   // en cours d'analyse
                'approuve',         // validé, non encore décaissé
                'rejete',           // refusé
                'decaisse',         // argent versé, remboursements pas encore commencés
                'en_cours',         // remboursements en cours, dans les délais
                'en_retard',        // au moins une échéance dépassée
                'solde',            // totalement remboursé
                'annule',           // annulé avant décaissement
            ])->default('en_attente');

            // ——— Approbation ———
            $table->foreignId('approuve_par')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->timestamps();

            // ——— Index ———
            $table->index('statut');
            $table->index('membre_id');
            $table->index('agent_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prets');
    }
};

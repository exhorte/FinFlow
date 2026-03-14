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
        Schema::create('echeances', function (Blueprint $table) {
            $table->bigIncrements('id');

            // Prêt auquel appartient cette échéance
            $table->foreignId('pret_id')
                  ->constrained('prets')
                  ->cascadeOnDelete();          // suppression en cascade avec le prêt

            // Numéro d'ordre de l'échéance dans le calendrier (1, 2, 3 …)
            $table->integer('numero_echeance');

            // ——— Dates ———
            $table->date('date_prevue');
            $table->date('date_paiement')->nullable();      // date effective de paiement

            // ——— Décomposition du montant ———
            $table->decimal('capital_du', 15, 2);           // part de capital à rembourser
            $table->decimal('interet_du', 15, 2);           // part d'intérêts
            $table->decimal('penalite', 15, 2)->default(0.00);
            $table->decimal('montant_total', 15, 2);        // capital + intérêt + pénalité

            // ——— Avancement du paiement ———
            $table->decimal('montant_paye', 15, 2)->default(0.00);

            // ——— Statut ———
            $table->enum('statut', [
                'en_attente',   // pas encore arrivée à échéance
                'paye',         // totalement payée
                'partiel',      // partiellement payée
                'en_retard',    // date dépassée, non soldée
            ])->default('en_attente');

            $table->timestamps();

            // ——— Index ———
            $table->index('date_prevue');
            $table->index('statut');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('echeances');
    }
};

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
        Schema::create('remboursements', function (Blueprint $table) {
            $table->bigIncrements('id');

            // Référence unique du remboursement (ex: RMB-2025-0001)
            $table->string('reference')->unique();

            // ——— Relations ———
            $table->foreignId('pret_id')
                  ->constrained('prets')
                  ->restrictOnDelete();         // on ne supprime pas un prêt ayant des remboursements

            $table->foreignId('echeance_id')
                  ->constrained('echeances')
                  ->restrictOnDelete();         // idem pour les échéances

            $table->foreignId('agent_id')
                  ->constrained('users')
                  ->restrictOnDelete();         // agent ayant encaissé le paiement

            // ——— Montant & date ———
            $table->decimal('montant_paye', 15, 2);
            $table->timestamp('date_paiement');            // horodatage précis de la transaction

            // ——— Mode de paiement ———
            $table->enum('mode_paiement', [
                'especes',
                'virement',
                'mobile_money',
                'cheque',
            ]);

            // Numéro ou identifiant externe de la transaction (ex: numéro de bordereau, ID Mobile Money…)
            $table->string('reference_externe')->nullable();

            // Note libre de l'agent
            $table->text('note')->nullable();

            $table->timestamps();

            // ——— Index ———
            $table->index('date_paiement');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('remboursements');
    }
};

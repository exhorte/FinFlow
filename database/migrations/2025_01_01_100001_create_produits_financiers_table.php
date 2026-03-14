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
        Schema::create('produits_financiers', function (Blueprint $table) {
            $table->bigIncrements('id');

            // Nom commercial du produit
            $table->string('nom');

            // Description détaillée du produit
            $table->text('description')->nullable();

            // Taux d'intérêt annuel en pourcentage (ex: 15.00 pour 15%)
            $table->decimal('taux_interet', 5, 2)->comment('Taux annuel en %');

            // Plage des montants accordables
            $table->decimal('montant_min', 15, 2)->comment('Montant minimum en FCFA');
            $table->decimal('montant_max', 15, 2)->comment('Montant maximum en FCFA');

            // Plage des durées de remboursement en mois
            $table->integer('duree_min')->comment('Durée minimum en mois');
            $table->integer('duree_max')->comment('Durée maximum en mois');

            // Méthode de calcul des intérêts
            $table->enum('methode_calcul', ['lineaire', 'degressif'])->default('degressif');

            // Pénalité de retard en pourcentage
            $table->decimal('penalite_retard', 5, 2)->default(0.00)->comment('Pénalité retard en %');

            // Disponibilité du produit
            $table->boolean('is_actif')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produits_financiers');
    }
};

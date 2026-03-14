<?php

namespace App\Http\Requests;

use App\Models\ProduitFinancier;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class PretRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'membre_id'       => ['required', 'exists:membres,id'],
            'produit_id'      => ['required', 'exists:produits_financiers,id'],
            'montant_demande' => ['required', 'numeric', 'min:1000'],
            'duree_mois'      => ['required', 'integer', 'min:1', 'max:60'],
            'motif'           => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'membre_id.required'       => 'Le membre est obligatoire.',
            'membre_id.exists'         => 'Le membre sélectionné est invalide.',
            'produit_id.required'      => 'Le produit financier est obligatoire.',
            'produit_id.exists'        => 'Le produit sélectionné est invalide.',
            'montant_demande.required' => 'Le montant est obligatoire.',
            'montant_demande.numeric'  => 'Le montant doit être un nombre.',
            'montant_demande.min'      => 'Le montant minimum est de 1 000 FCFA.',
            'duree_mois.required'      => 'La durée est obligatoire.',
            'duree_mois.integer'       => 'La durée doit être un nombre entier de mois.',
            'duree_mois.min'           => 'La durée minimum est de 1 mois.',
            'duree_mois.max'           => 'La durée maximum est de 60 mois.',
        ];
    }

    /**
     * Validation complémentaire : vérifie que le montant demandé
     * est dans la fourchette [montant_min, montant_max] du produit
     * et que la durée respecte les limites du produit.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            $produitId = $this->input('produit_id');
            $montant   = (float) $this->input('montant_demande');
            $duree     = (int)   $this->input('duree_mois');

            if (! $produitId) {
                return;
            }

            $produit = ProduitFinancier::find($produitId);

            if (! $produit) {
                return;
            }

            // ── Validation du montant ─────────────────────────────────
            if ($montant < (float) $produit->montant_min) {
                $v->errors()->add(
                    'montant_demande',
                    "Le montant minimum pour « {$produit->nom} » est de "
                    . number_format($produit->montant_min, 0, ',', ' ') . ' FCFA.'
                );
            }

            if ($montant > (float) $produit->montant_max) {
                $v->errors()->add(
                    'montant_demande',
                    "Le montant maximum pour « {$produit->nom} » est de "
                    . number_format($produit->montant_max, 0, ',', ' ') . ' FCFA.'
                );
            }

            // ── Validation de la durée ────────────────────────────────
            if ($duree < (int) $produit->duree_min) {
                $v->errors()->add(
                    'duree_mois',
                    "La durée minimum pour « {$produit->nom} » est de {$produit->duree_min} mois."
                );
            }

            if ($duree > (int) $produit->duree_max) {
                $v->errors()->add(
                    'duree_mois',
                    "La durée maximum pour « {$produit->nom} » est de {$produit->duree_max} mois."
                );
            }
        });
    }
}

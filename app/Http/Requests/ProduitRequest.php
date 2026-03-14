<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProduitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom'              => ['required', 'string', 'max:100'],
            'description'      => ['nullable', 'string'],
            'taux_interet'     => ['required', 'numeric', 'min:0', 'max:100'],
            'montant_min'      => ['required', 'numeric', 'min:0'],
            'montant_max'      => ['required', 'numeric', 'gt:montant_min'],
            'duree_min'        => ['required', 'integer', 'min:1'],
            'duree_max'        => ['required', 'integer', 'gt:duree_min'],
            'methode_calcul'   => ['required', 'in:lineaire,degressif'],
            'penalite_retard'  => ['required', 'numeric', 'min:0'],
            'is_actif'         => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required'              => 'Le nom du produit est obligatoire.',
            'taux_interet.required'     => 'Le taux d\'intérêt est obligatoire.',
            'montant_min.required'      => 'Le montant minimum est obligatoire.',
            'montant_max.required'      => 'Le montant maximum est obligatoire.',
            'montant_max.gt'            => 'Le montant maximum doit être supérieur au minimum.',
            'duree_min.required'        => 'La durée minimum est obligatoire.',
            'duree_max.required'        => 'La durée maximum est obligatoire.',
            'duree_max.gt'              => 'La durée maximum doit être supérieure au minimum.',
            'methode_calcul.required'   => 'La méthode de calcul est obligatoire.',
        ];
    }
}

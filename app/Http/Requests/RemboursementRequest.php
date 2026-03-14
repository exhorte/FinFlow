<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RemboursementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'pret_id'        => ['required', 'exists:prets,id'],
            'montant_paye'   => ['required', 'numeric', 'min:1'],
            'mode_paiement'  => ['required', 'in:especes,virement,depot_mobile,cheque'],
            'date_paiement'  => ['required', 'date', 'before_or_equal:now'],
            'reference_externe'  => ['nullable', 'string', 'max:100'],
            'note'               => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'pret_id.required'       => 'Le prêt est obligatoire.',
            'pret_id.exists'         => 'Le prêt sélectionné est invalide.',
            'montant_paye.required'  => 'Le montant du paiement est obligatoire.',
            'montant_paye.numeric'   => 'Le montant doit être un nombre.',
            'montant_paye.min'       => 'Le montant doit être supérieur à 0.',
            'mode_paiement.required' => 'Le mode de paiement est obligatoire.',
            'mode_paiement.in'       => 'Le mode de paiement sélectionné est invalide.',
            'date_paiement.required' => 'La date de paiement est obligatoire.',
            'date_paiement.date'     => 'La date de paiement est invalide.',
            'date_paiement.before_or_equal' => 'La date de paiement ne peut pas être dans le futur.',
        ];
    }
}

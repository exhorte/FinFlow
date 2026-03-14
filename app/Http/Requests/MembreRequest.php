<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MembreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // En update, $this->route('membre') retourne l'instance du modèle
        $membreId = $this->route('membre')?->id ?? $this->route('membre');

        return [
            'nom'            => ['required', 'string', 'max:100'],
            'prenom'         => ['required', 'string', 'max:100'],
            'telephone'      => [
                'required',
                'string',
                'max:20',
                Rule::unique('membres', 'telephone')->ignore($membreId),
            ],
            'genre'          => ['required', Rule::in(['M', 'F'])],
            'statut'         => ['required', Rule::in(['actif', 'suspendu', 'cloture'])],
            'agent_id'       => ['required', 'exists:users,id'],
            'adresse'        => ['nullable', 'string'],
            'piece_identite' => ['nullable', 'string', 'max:50'],
            'date_naissance' => ['nullable', 'date', 'before:today'],
            'photo'          => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required'           => 'Le nom est obligatoire.',
            'prenom.required'        => 'Le prénom est obligatoire.',
            'telephone.required'     => 'Le téléphone est obligatoire.',
            'telephone.unique'       => 'Ce numéro de téléphone est déjà utilisé.',
            'genre.required'         => 'Le genre est obligatoire.',
            'genre.in'               => 'Le genre doit être M ou F.',
            'statut.required'        => 'Le statut est obligatoire.',
            'statut.in'              => 'Statut invalide.',
            'agent_id.required'      => 'L\'agent responsable est obligatoire.',
            'agent_id.exists'        => 'L\'agent sélectionné n\'existe pas.',
            'date_naissance.before'  => 'La date de naissance doit être antérieure à aujourd\'hui.',
            'photo.image'            => 'Le fichier doit être une image.',
            'photo.mimes'            => 'La photo doit être au format JPEG ou PNG.',
            'photo.max'              => 'La photo ne doit pas dépasser 2 Mo.',
        ];
    }
}

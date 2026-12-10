<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nom' => 'required|string|max:60',
            'prenom' => 'nullable|string|max:60',
            'date_naissance' => 'required|date',
            'sexe' => 'required|in:M,F',
            'classe_id' => 'required|exists:classes,id', // On cible la table 'classes'
            'lieu_naissance' => 'nullable|string',
            'telephone_parent' => 'nullable|string',
            'adresse' => 'nullable|string',
            'est_redoublant' => 'nullable|boolean',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120', // Limite de 5MB

            'name_father' => 'nullable|string|max:60',
            'name_mother' => 'nullable|string|max:60',
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom est requis.',
            'prenom.string' => 'Le prénom doit être une chaîne de caractères.',
            'date_naissance.required' => 'La date de naissance est requise.',
            'date_naissance.date' => 'La date de naissance doit être une date valide.',
            'sexe.required' => 'Le sexe est requis.',
            'sexe.in' => 'Le sexe doit être soit "M" pour masculin, soit "F" pour féminin.',
            'classe_id.required' => 'La classe est requise.',
            'classe_id.exists' => 'La classe sélectionnée n\'existe pas.',
            'photo.image' => 'Le fichier doit être une image.',
            'photo.mimes' => 'L\'image doit être au format jpeg, png, jpg ou gif.',
            'photo.max' => 'L\'image ne doit pas dépasser 5MB.',
        ];
    }
}

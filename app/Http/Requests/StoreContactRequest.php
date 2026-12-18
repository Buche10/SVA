<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validación del formulario público de consulta. authorize = true porque la ruta
 * es abierta; la defensa contra abuso vive en el throttle de la ruta y el honeypot.
 */
class StoreContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $validMatterTypes = array_column(config('firm.matter_types', []), 'value');

        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => ['nullable', 'string', 'max:50', 'regex:/^[0-9\+\-\s\(\)]+$/'],
            'city' => 'nullable|string|max:255',
            'matter_type' => ['required', 'string', Rule::in($validMatterTypes)],
            'message' => 'nullable|string|max:2000',
            // Consentimiento LOPDP obligatorio: sin "sí" explícito no hay base legal.
            'consent' => 'accepted',
        ];
    }

    protected function getRedirectUrl(): string
    {
        $base = preg_replace('/#.*$/', '', parent::getRedirectUrl());
        $parts = parse_url($base);

        if (empty($parts['path']) && isset($parts['scheme'], $parts['host'])) {
            $port = isset($parts['port']) ? ':'.$parts['port'] : '';
            $query = isset($parts['query']) ? '?'.$parts['query'] : '';
            $base = $parts['scheme'].'://'.$parts['host'].$port.'/'.$query;
        }

        return $base.'#contacto';
    }

    public function messages(): array
    {
        return [
            'consent.accepted' => 'Necesitamos su consentimiento para poder contactarle.',
            'email.required' => 'Déjenos un correo para poder responderle.',
            'matter_type.required' => 'Indíquenos el tipo de asunto de su consulta.',
        ];
    }
}

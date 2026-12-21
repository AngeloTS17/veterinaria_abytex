<?php

namespace App\Http\Requests\Site;

use App\Enums\PetSpecies;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'owner_name' => ['required', 'string', 'max:120'],
            'owner_phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\s().-]{6,30}$/'],
            'owner_email' => ['nullable', 'email', 'max:191'],
            'pet_name' => ['required', 'string', 'max:80'],
            'pet_species' => ['required', Rule::in(array_keys(PetSpecies::options()))],
            'service_id' => ['required', 'integer', Rule::exists('services', 'id')->where('is_active', true)],
            'preferred_date' => ['required', 'date', 'after_or_equal:today'],
            'preferred_time' => ['nullable', 'date_format:H:i'],
            'reason' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'string' => 'El campo :attribute debe ser texto.',
            'email' => 'Ingresa un correo electrónico válido.',
            'integer' => 'Selecciona un servicio válido.',
            'max' => 'El campo :attribute no debe superar :max caracteres.',
            'regex' => 'El teléfono solo puede contener números, espacios y los signos +, -, ( ).',
            'exists' => 'El servicio seleccionado no está disponible.',
            'date' => 'Ingresa una fecha válida.',
            'date_format' => 'La hora debe tener el formato HH:MM.',
            'in' => 'Selecciona una opción válida.',
            'after_or_equal' => 'La fecha debe ser hoy o una fecha futura.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'owner_name' => 'nombre completo',
            'owner_phone' => 'teléfono',
            'owner_email' => 'correo electrónico',
            'pet_name' => 'nombre de la mascota',
            'pet_species' => 'especie',
            'service_id' => 'servicio',
            'preferred_date' => 'fecha preferida',
            'preferred_time' => 'hora preferida',
            'reason' => 'motivo de la consulta',
        ];
    }
}

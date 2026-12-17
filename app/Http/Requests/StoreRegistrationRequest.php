<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Правила формы «Регистрация на митап». Используются Livewire-компонентом
 * RegistrationForm (rules()/messages()/attributes()) и пригодны для
 * обычного контроллера/API.
 */
class StoreRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'company' => ['nullable', 'string', 'max:120'],
            'track_id' => ['nullable', 'integer', Rule::exists('tracks', 'id')],
            'consent' => ['accepted'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'name.required' => 'Укажите имя и фамилию.',
            'consent.accepted' => 'Нужно согласие на обработку персональных данных.',
            'track_id.exists' => 'Выберите трек из списка.',
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'name' => 'имя и фамилия',
            'company' => 'компания',
            'track_id' => 'трек',
            'consent' => 'согласие',
        ];
    }
}

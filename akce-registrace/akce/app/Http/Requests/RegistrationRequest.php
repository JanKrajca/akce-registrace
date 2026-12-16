<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Na skrytou nebo proběhlou akci se nelze registrovat
        abort_unless($this->route('event')->isVisible(), 404);

        return true;
    }

    /** E-mail sjednotíme, aby „A@b.cz“ a „a@b.cz“ byla stejná adresa. */
    protected function prepareForValidation(): void
    {
        if (is_string($this->email)) {
            $this->merge(['email' => mb_strtolower(trim($this->email))]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'string', 'email', 'max:255',
                Rule::unique('registrations')->where('event_id', $this->route('event')->id),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Zadejte jméno.',
            'email.required' => 'Zadejte e-mail.',
            'email.email' => 'Zadejte platný e-mail.',
            'email.unique' => 'Tento e-mail je už na akci registrovaný.',
            'max' => 'Text je příliš dlouhý.',
        ];
    }
}

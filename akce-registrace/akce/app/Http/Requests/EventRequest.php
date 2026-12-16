<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Při úpravě nesmí kapacita klesnout pod počet už přihlášených
        $min = max(1, $this->route('event')?->registrations()->count() ?? 0);

        return [
            'title' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'capacity' => ['required', 'integer', "min:$min", 'max:100000'],
            'published' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Zadejte název akce.',
            'location.required' => 'Zadejte místo konání.',
            'starts_at.required' => 'Zadejte začátek akce.',
            'starts_at.date' => 'Začátek musí být platné datum.',
            'capacity.required' => 'Zadejte kapacitu.',
            'capacity.integer' => 'Kapacita musí být celé číslo.',
            'capacity.min' => 'Kapacita musí být nejméně :min.',
            'max' => 'Hodnota je příliš velká nebo dlouhá.',
        ];
    }
}

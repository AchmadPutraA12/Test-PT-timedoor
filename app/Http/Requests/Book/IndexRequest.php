<?php

namespace App\Http\Requests\Book;

use Illuminate\Foundation\Http\FormRequest;

class IndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q'        => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'integer', 'in:10,20,30,40,50,60,70,80,90,100'],
        ];
    }

    public function perPage(): int
    {
        return (int) ($this->input('per_page', 10));
    }

    public function q(): ?string
    {
        $q = trim((string) $this->input('q', ''));
        return $q === '' ? null : $q;
    }
}

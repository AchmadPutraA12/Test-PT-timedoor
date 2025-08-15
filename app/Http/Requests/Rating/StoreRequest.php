<?php

namespace App\Http\Requests\Rating;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'author_id' => ['required', 'exists:authors,id'],
            'book_id'   => ['required', 'exists:books,id'],
            'score'     => ['required', 'integer', 'between:1,10'],
        ];
    }
}

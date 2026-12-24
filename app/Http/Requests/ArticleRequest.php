<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        $presence = $this->isMethod('PATCH') ? ['sometimes', 'required'] : ['required'];

        return [
            'title' => [...$presence, 'string', 'min:3', 'max:255'],
            'content' => [...$presence, 'string', 'min:10', 'max:10000'],
            'published_at' => ['nullable', 'date'],
        ];
    }
}

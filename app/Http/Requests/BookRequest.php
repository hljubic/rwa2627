<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'author_id' => ['required', Rule::exists('authors', 'id')->whereNull('deleted_at')],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'isbn' => ['required', 'digits:13', Rule::unique('books', 'isbn')->ignore($this->route('book'))],
            'language' => ['required', Rule::in(['hr', 'bs', 'sr', 'en', 'de'])],
            'pages' => ['required', 'integer', 'min:1'],
            'copies' => ['required', 'integer', 'between:1,255'],
            'is_available' => ['required', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Polje :attribute je obavezno.',
            'exists' => 'Odabrani :attribute ne postoji.',
            'isbn.unique' => 'Knjiga s tim ISBN-om već postoji.',
            'isbn.digits' => 'ISBN mora imati točno :digits znamenki.',
            'integer' => 'Polje :attribute mora biti cijeli broj.',
            'min' => 'Polje :attribute mora biti najmanje :min.',
            'between' => 'Polje :attribute mora biti između :min i :max.',
            'max' => 'Polje :attribute smije imati najviše :max znakova.',
            'date' => 'Polje :attribute nije ispravan datum.',
            'in' => 'Odabrani :attribute nije dopušten.',
        ];
    }

    public function attributes(): array
    {
        return [
            'author_id' => 'autor',
            'title' => 'naslov',
            'subtitle' => 'podnaslov',
            'isbn' => 'ISBN',
            'language' => 'jezik',
            'pages' => 'broj stranica',
            'copies' => 'broj primjeraka',
            'published_at' => 'datum objave',
        ];
    }
}

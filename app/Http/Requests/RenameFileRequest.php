<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RenameFileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'file_name' => trim((string) $this->input('file_name')),
        ]);
    }

    public function rules(): array
    {
        return [
            'file_name' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'file_name.required' => 'Введите новое имя файла.',
            'file_name.max' => 'Имя файла не должно превышать 255 символов.',
        ];
    }
}

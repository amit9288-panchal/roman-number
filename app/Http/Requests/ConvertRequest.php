<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConvertRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return string[]
     */
    public function rules(): array
    {
        \Log::info('Validation triggered', ['input' => $this->all()]);
        return ['integer' => 'required|integer|min:1|max:3999'];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:5', 'max:255'],
            'prix' => ['required', 'string','max:255'],
            'content' => ['required', 'string', 'min:8', 'max:1024'],
            'quartier' => ['required', 'string', 'max:50'],
            'numero' => ['required', 'string', 'min:8', 'max:25'],
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048', 
        ];
    }
}

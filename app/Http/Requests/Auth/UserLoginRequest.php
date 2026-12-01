<?php

namespace App\Http\Requests\Auth;

use App\Models\Base\User;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UserLoginRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email'    => ['required', Rule::when($this->input('email') !== 'root', ['email']),],
            'password' => ['required', 'string', 'min:4', 'max:255'],
        ];
    }
}

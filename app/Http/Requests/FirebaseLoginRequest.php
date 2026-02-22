<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class FirebaseLoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'idToken' => ['required', 'string', 'min:50'],
        ];
    }
}



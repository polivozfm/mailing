<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class ClientsFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'correo' => ['nullable', 'email', 'max:255'],
            'uid' => ['nullable', 'string', 'max:128'],
            'planId' => ['nullable', 'string', 'max:64'],
            'pais' => ['nullable', 'string', 'max:80'],
            'genero' => ['nullable', 'string', 'max:40'],
            'created_from' => ['nullable', 'date'],
            'created_to' => ['nullable', 'date'],

            // paginación cursor
            'cursor' => ['nullable', 'string', 'max:256'],
        ];
    }

    public function filters(): array
    {
        return [
            'correo' => $this->input('correo') ? mb_strtolower(trim((string)$this->input('correo'))) : null,
            'uid' => $this->input('uid') ? trim((string)$this->input('uid')) : null,
            'planId' => $this->input('planId') ? trim((string)$this->input('planId')) : null,
            'pais' => $this->input('pais') ? trim((string)$this->input('pais')) : null,
            'genero' => $this->input('genero') ? trim((string)$this->input('genero')) : null,
            'created_from' => $this->input('created_from'),
            'created_to' => $this->input('created_to'),
        ];
    }
}



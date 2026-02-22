<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class NewsletterUpsertRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'template_id' => ['required','integer','exists:html_templates,id'],
            'subject' => ['required','string','max:200'],
            'date_send' => ['required','date'],
            'recipients_json' => ['required','string','min:2'], // se parsea y valida
        ];
    }
}



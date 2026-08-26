<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class StoreForumTopicRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:5000'], // vira a primeira "reply" do tópico
            // "slug" não vem do cliente — é gerado em prepareForValidation() a
            // partir do título. Continua nas rules (só "required") para que
            // $request->validated('slug') o devolva depois.
            'slug' => ['required', 'string'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->title) {
            $this->merge(['slug' => Str::slug($this->title) . '-' . Str::random(4)]);
        }
    }
}

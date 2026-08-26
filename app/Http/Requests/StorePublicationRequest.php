<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class StorePublicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        // A autorização "és admin?" já foi feita pela PublicationPolicy
        // (via $this->authorize() no controller) antes deste Request ser
        // validado — aqui só validamos a FORMA dos dados, não quem os envia.
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'cover_path' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,published'],
            // gerado em prepareForValidation(); fica nas rules só para que
            // validated() o inclua no array final.
            'slug' => ['required', 'string', 'unique:publications,slug'],
        ];
    }

    // Geramos o slug aqui a partir do título, em vez de pedir ao cliente
    // para o inventar — evita duplicados e erros de formatação.
    protected function prepareForValidation(): void
    {
        if ($this->title && ! $this->slug) {
            $this->merge(['slug' => Str::slug($this->title)]);
        }
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'location' => ['nullable', 'string', 'max:255'],
            'is_online' => ['boolean'],
            'registration_url' => ['nullable', 'url'],
            'cover_path' => ['nullable', 'string'],
            // gerado em prepareForValidation(); fica nas rules só para que
            // validated() o inclua no array final.
            'slug' => ['required', 'string', 'unique:events,slug'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->title && ! $this->slug) {
            $this->merge(['slug' => Str::slug($this->title) . '-' . now()->format('Y')]);
        }
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\FacebookEmbed;

class CreateFacebookEmbedRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
       $rules = FacebookEmbed::$rules;

        return $rules;
    }
}
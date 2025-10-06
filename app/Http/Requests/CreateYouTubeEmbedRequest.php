<?php

namespace App\Http\Requests;

use App\Models\YouTubeEmbed;
use Illuminate\Foundation\Http\FormRequest;

class CreateYouTubeEmbedRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return YouTubeEmbed::$rules;
    }
}
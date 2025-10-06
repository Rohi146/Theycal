<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TestimonialComment extends Model
{
    use HasFactory;

    protected $table = 'testimonial_comments';

    protected $fillable = [
        'vcard_id',
        'name',
        'comment',
    ];

    public function vcard(): BelongsTo
    {
        return $this->belongsTo(Vcard::class);
    }
}

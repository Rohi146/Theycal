<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class YouTubeEmbed extends Model
{
    use HasFactory;

    protected $table = 'youtube_embeds';

    protected $fillable = [
        'type',
        'embedtag',
        'vcard_id',
    ];

    protected $casts = [
        'type' => 'integer',
        'embedtag' => 'string',
        'vcard_id' => 'integer',
    ];

   public static $rules = [
    'type' => 'required|in:0', // Only video type
    'embedtag' => 'required|nullable|string', // Allow string (URL or iframe)
];

    const TYPE_VIDEO = 0;

    const TYPE = [
        self::TYPE_VIDEO => 'Video',
    ];

    public function vcard(): BelongsTo
    {
        return $this->belongsTo(Vcard::class, 'vcard_id');
    }

    public function getTypeNameAttribute($value): string
    {
        return self::TYPE[$this->type];
    }
}
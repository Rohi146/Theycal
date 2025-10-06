<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DynamicVcard extends Model
{
    use HasFactory;

    protected $fillable = [
        'vcard_id',
        'primary_color',
        'back_color',
        'back_seconds_color',
        'button_text_color',
        'text_label_color',
        'text_description_color',
        'sticky_bar',
        'cards_back',
        'button_style',
        'social_icon_color',
        'section_name_1', 'section_order_1',
        'section_name_2', 'section_order_2',
        'section_name_3', 'section_order_3',
        'section_name_4', 'section_order_4',
        'section_name_5', 'section_order_5',
        'section_name_6', 'section_order_6',
        'section_name_7', 'section_order_7',
        'section_name_8', 'section_order_8',
        'section_name_9', 'section_order_9',
        'section_name_10', 'section_order_10',
    ];

    public function vcard(): BelongsTo
    {
        return $this->belongsTo(Vcard::class, 'vcard_id');
    }
}

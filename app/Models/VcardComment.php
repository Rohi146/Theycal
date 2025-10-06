<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VcardComment extends Model
{
    use HasFactory;

    protected $fillable = ['vcard_id', 'comment'];

    public function vcard()
    {
        return $this->belongsTo(Vcard::class);
    }
}

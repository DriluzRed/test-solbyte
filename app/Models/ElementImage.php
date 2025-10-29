<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ElementImage extends Model
{
    protected $fillable = ['element_id', 'image_url'];

    public function element()
    {
        return $this->belongsTo(Element::class);
    }
}

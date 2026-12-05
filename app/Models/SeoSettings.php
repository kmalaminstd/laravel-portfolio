<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoSettings extends Model
{
    protected $guarded = [];

    public function media()
    {
        return $this->belongsTo(Media::class);
    }
}

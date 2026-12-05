<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_current' => 'boolean',
            'is_published' => 'boolean',
            'display_order' => 'integer',
        ];
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('display_order')->orderByDesc('start_date');
    }

    public function responsibilitiesList(): array
    {
        if (blank($this->responsibilities)) {
            return [];
        }
        $decoded = json_decode($this->responsibilities, true);
        if (is_array($decoded)) {
            return array_values(array_filter(array_map('trim', $decoded)));
        }
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $this->responsibilities))));
    }

    public function technologiesList(): array
    {
        if (blank($this->technologies)) {
            return [];
        }
        $decoded = json_decode($this->technologies, true);
        if (is_array($decoded)) {
            return array_values(array_filter(array_map('trim', $decoded)));
        }
        return array_values(array_filter(array_map('trim', explode(',', $this->technologies))));
    }
}

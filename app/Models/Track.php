<?php

namespace App\Models;

use App\Enums\TrackColor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Track extends Model
{
    /** @use HasFactory<\Database\Factories\TrackFactory> */
    use HasFactory;

    protected $fillable = ['name', 'slug', 'color', 'description', 'sort'];

    protected function casts(): array
    {
        return [
            'color' => TrackColor::class,
            'sort' => 'integer',
        ];
    }

    public function talks(): HasMany
    {
        return $this->hasMany(Talk::class);
    }

    public function speakers(): HasMany
    {
        return $this->hasMany(Speaker::class);
    }

    public function badgeClasses(): string
    {
        return ($this->color ?? TrackColor::Slate)->badgeClasses();
    }
}

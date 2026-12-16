<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'location', 'starts_at', 'capacity', 'published'];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime', 'capacity' => 'integer', 'published' => 'boolean'];
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    /** Pouze publikované akce, které teprve začnou. */
    public function scopeVisible(Builder $query): void
    {
        $query->where('published', true)->where('starts_at', '>', now());
    }

    public function isVisible(): bool
    {
        return $this->published && $this->starts_at->isFuture();
    }

    /** Zbývající místa. Využije počet z withCount(), pokud je načtený. */
    public function remaining(): int
    {
        $taken = $this->registrations_count ?? $this->registrations()->count();

        return max(0, $this->capacity - $taken);
    }
}

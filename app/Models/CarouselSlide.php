<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'title',
    'subtitle',
    'badge_text',
    'type',
    'media_url',
    'poster_url',
    'projection_title',
    'primary_button_text',
    'primary_button_url',
    'secondary_button_text',
    'secondary_button_url',
    'sort_order',
    'is_unlimited',
    'starts_at',
    'ends_at',
    'is_visible',
    'created_by',
])]
class CarouselSlide extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_visible' => 'boolean',
            'is_unlimited' => 'boolean',
            'starts_at' => 'date',
            'ends_at' => 'date',
            'sort_order' => 'integer',
        ];
    }

    /**
     * User who created the slide.
     *
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Scope for publicly visible and date-active slides.
     *
     * @param  Builder<CarouselSlide>  $query
     */
    public function scopeVisible(Builder $query): void
    {
        $today = now()->toDateString();

        $query->where('is_visible', true)
            ->where(function (Builder $q) use ($today): void {
                $q->where('is_unlimited', true)
                    ->orWhere(function (Builder $dateQuery) use ($today): void {
                        $dateQuery->where(function (Builder $start) use ($today): void {
                            $start->whereNull('starts_at')->orWhereDate('starts_at', '<=', $today);
                        })->where(function (Builder $end) use ($today): void {
                            $end->whereNull('ends_at')->orWhereDate('ends_at', '>=', $today);
                        });
                    });
            });
    }

    /**
     * Scope for ordering slides by active date (newest first).
     *
     * @param  Builder<CarouselSlide>  $query
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderByRaw('COALESCE(starts_at, created_at) DESC')->orderBy('id', 'desc');
    }

    /**
     * Determine if the slide is currently within its active schedule window.
     */
    public function isCurrentlyActive(): bool
    {
        if (! $this->is_visible || $this->trashed()) {
            return false;
        }

        if ($this->is_unlimited) {
            return true;
        }

        $today = now()->startOfDay();

        if ($this->starts_at !== null && $this->starts_at->startOfDay()->gt($today)) {
            return false;
        }

        if ($this->ends_at !== null && $this->ends_at->endOfDay()->lt($today)) {
            return false;
        }

        return true;
    }

    /**
     * Determine if this slide features a video projection.
     */
    public function isVideo(): bool
    {
        return $this->type === 'video';
    }

    /**
     * Determine if this slide features an image projection.
     */
    public function isImage(): bool
    {
        return $this->type === 'image';
    }

    /**
     * Determine if this slide is text-only (editorial / no media).
     */
    public function isTextOnly(): bool
    {
        return $this->type === 'none';
    }
}

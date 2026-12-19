<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable(['title', 'slug', 'survey_code', 'description', 'category', 'target_vereda', 'status', 'is_published', 'is_unlimited', 'starts_at', 'ends_at', 'questions', 'created_by'])]
class Survey extends Model
{
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'is_unlimited' => 'boolean',
            'starts_at' => 'date',
            'ends_at' => 'date',
            'questions' => 'array',
        ];
    }

    /**
     * Auto-generate slug and unique survey_code on creation if empty.
     */
    protected static function booted(): void
    {
        static::creating(function (Survey $survey): void {
            if (empty($survey->slug)) {
                $survey->slug = Str::slug($survey->title).'-'.Str::random(6);
            }
            if (empty($survey->survey_code)) {
                $survey->survey_code = self::generateUniqueCode();
            }
        });
    }

    /**
     * Generate a unique identification code for a survey.
     */
    public static function generateUniqueCode(): string
    {
        do {
            $code = 'ENC-'.now()->format('Y').'-'.strtoupper(Str::random(6));
        } while (self::query()->where('survey_code', $code)->exists());

        return $code;
    }

    /**
     * Creator of the survey.
     *
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Responses submitted for this survey.
     *
     * @return HasMany<SurveyResponse, $this>
     */
    public function responses(): HasMany
    {
        return $this->hasMany(SurveyResponse::class, 'survey_id');
    }

    /**
     * Scope for published surveys.
     *
     * @param  Builder<Survey>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /**
     * Scope for active surveys.
     *
     * @param  Builder<Survey>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('status', 'active');
    }

    /**
     * Scope for vereda filtering (null means applies to all veredas).
     *
     * @param  Builder<Survey>  $query
     */
    public function scopeTargetedFor(Builder $query, ?string $vereda): void
    {
        if ($vereda === null || $vereda === '') {
            return;
        }

        $query->where(function (Builder $q) use ($vereda): void {
            $q->whereNull('target_vereda')
                ->orWhere('target_vereda', '')
                ->orWhere('target_vereda', $vereda);
        });
    }

    /**
     * Check if survey is actively accepting responses within its validity window.
     */
    public function isActive(): bool
    {
        if ($this->status !== 'active' || ! $this->is_published) {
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
     * Get the dynamic public URL for this survey.
     */
    public function publicUrl(): string
    {
        return route('surveys.public.show', ['code' => $this->survey_code ?: $this->slug]);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'survey_id',
    'survey_code',
    'user_id',
    'respondent_name',
    'respondent_email',
    'ip_address',
    'answers',
    'notes',
    'status',
    'response_year',
    'response_month',
    'response_day',
    'responded_at',
])]
class SurveyResponse extends Model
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
            'answers' => 'array',
            'response_year' => 'integer',
            'response_month' => 'integer',
            'response_day' => 'integer',
            'responded_at' => 'datetime',
        ];
    }

    /**
     * Survey being answered.
     *
     * @return BelongsTo<Survey, $this>
     */
    public function survey(): BelongsTo
    {
        return $this->belongsTo(Survey::class, 'survey_id');
    }

    /**
     * User who answered.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

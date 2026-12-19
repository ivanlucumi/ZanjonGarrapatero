<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'name',
    'role_title',
    'committee',
    'vereda',
    'bio',
    'phone',
    'email',
    'photo_url',
    'sort_order',
    'is_visible',
    'created_by',
])]
class BoardMember extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Canonical organigrama nodes matching the Consejo Comunitario governance structure.
     *
     * @var array<int, string>
     */
    public const ORGANIGRAMA_INSTANCES = [
        'Asamblea General',
        'Representante Legal',
        'Junta Directiva',
        'Palenques',
        'Organizaciones Gremiales',
        'Guardia Cimarrona',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_visible' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * User who created the record.
     *
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Scope for publicly visible board members.
     *
     * @param  Builder<BoardMember>  $query
     */
    public function scopeVisible(Builder $query): void
    {
        $query->where('is_visible', true);
    }

    /**
     * Scope for ordering board members.
     *
     * @param  Builder<BoardMember>  $query
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }
}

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
    'description',
    'icon',
    'sort_order',
    'is_visible',
    'created_by',
])]
class OrganizationPillar extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Available Font Awesome 4.7.0 icons for organizational pillars.
     *
     * @var array<string, string>
     */
    public const AVAILABLE_ICONS = [
        'fa-sitemap' => 'Estructura / Junta de Gobierno',
        'fa-shield' => 'Guardia Cimarrona / Protección',
        'fa-users' => 'Comité de Mujeres / Comunidad',
        'fa-tree' => 'Tierras y Ambiente',
        'fa-university' => 'Asamblea / Gobernanza',
        'fa-compass' => 'Territorio y Veredas',
        'fa-music' => 'Cultura y Saberes',
        'fa-book' => 'Educación y Memoria',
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
     * User who created the pillar.
     *
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Scope for publicly visible pillars.
     *
     * @param  Builder<OrganizationPillar>  $query
     */
    public function scopeVisible(Builder $query): void
    {
        $query->where('is_visible', true);
    }

    /**
     * Scope for ordering pillars.
     *
     * @param  Builder<OrganizationPillar>  $query
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }
}

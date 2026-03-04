<?php

namespace Haunt\Roles\Models;

use Haunt\Common\Extend\Model\Model;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

/**
 ***** Properties
 * @property int         $id
 * @property string      $name
 * @property string      $key
 * @property string|null $description
 * @property string      $color
 * @property array       $groups
 * @property object      $created_at
 * @property object      $updated_at
 ***** Attributes
 ***** Relationships
 ***** Scopes
 * @method static Builder forGroup(string $group)
 ***** Methods
 * @method bool hasGroup(string $group)
 */
class Role extends Model
{
    use HasSlug;

    protected $table = 'roles';

    protected $attributes = [
        'description' => null,
        'color' => 'gray',
        'groups' => '[]',
    ];

    protected $casts = [
        'groups' => 'array',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('key');
    }

    #[Scope]
    public function forGroup(Builder $query, string $group): void
    {
        $query->whereJsonContains('groups', $group);
    }

    public function hasGroup(string $group): bool
    {
        return collect($this->groups)->contains($group);
    }
}

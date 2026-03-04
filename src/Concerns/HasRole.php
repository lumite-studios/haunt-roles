<?php

namespace Haunt\Roles\Concerns;

use Haunt\Roles\Models\Role;
use Illuminate\Database\Eloquent\Casts\Attribute;

/**
 ***** Attributes
 * @property bool $is_administrator
 * @property bool $is_owner
 * @property bool $is_staff
 ***** Relationships
 * @property null|Role $role
 */
trait HasRole
{
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    protected function isAdministrator(): Attribute
    {
        return Attribute::make(
            get: fn (): bool => $this->role?->hasGroup('administrator') ?? false,
        );
    }

    protected function isOwner(): Attribute
    {
        return Attribute::make(
            get: fn (): bool => $this->role?->hasGroup('owner') ?? false,
        );
    }

    protected function isStaff(): Attribute
    {
        return Attribute::make(
            get: fn (): bool => $this->role !== null,
        );
    }
}

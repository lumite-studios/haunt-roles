<?php

namespace Haunt\Roles\Models;

use Haunt\Common\Extend\Model\Model;

/**
 ***** Properties
 * @property int    $id
 * @property string $key
 * @property object $created_at
 * @property object $updated_at
 ***** Attributes
 ***** Relationships
 ***** Scopes
 ***** Methods
 */
class RoleGroup extends Model
{
    protected $table = 'roles_groups';

    protected $attributes = [
        //
    ];

    protected $casts = [
        //
    ];
}

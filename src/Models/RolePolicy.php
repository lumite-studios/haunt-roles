<?php

namespace Haunt\Roles\Models;

use Haunt\Common\Extend\Model\Authenticatable;

class RolePolicy
{
    public function viewAny(Authenticatable $auth): bool
    {
        return $auth->is_owner;
    }

    public function create(Authenticatable $auth): bool
    {
        return $auth->is_owner;
    }

    public function update(Authenticatable $auth, Role $model): bool
    {
        return $auth->is_owner;
    }

    public function delete(Authenticatable $auth, Role $model): bool
    {
        return $auth->is_owner && ! $model->hasGroup('owner');
    }
}

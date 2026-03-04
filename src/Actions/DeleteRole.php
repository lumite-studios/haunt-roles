<?php

namespace Haunt\Roles\Actions;

use Haunt\Common\Extend\Action;
use Haunt\Roles\Models\Role;

class DeleteRole extends Action
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('delete', $this->role);
    }

    public function handle(Role $role): bool
    {
        $this->set('role', $role)->validate();

        return $role->delete();
    }
}

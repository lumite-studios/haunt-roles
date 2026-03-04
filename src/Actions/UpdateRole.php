<?php

namespace Haunt\Roles\Actions;

use Haunt\Common\Extend\Action;
use Haunt\Roles\Models\Role;

class UpdateRole extends Action
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('update', $this->role);
    }

    public function rules(): array
    {
        return [
            'name' => RoleValidation::name(),
            'description' => RoleValidation::description(),
            'color' => RoleValidation::color(),
            'groups' => RoleValidation::groups(),
        ];
    }

    public function handle(Role $role, array $attributes): Role
    {
        $validated = $this->set('role', $role)->validate($attributes);

        $role->update($validated);

        return $role;
    }

    protected function errors(array $attributes): void
    {
        $role = $this->get('role');

        // cannot NOT have an "owner" group
        if (
            $role->hasGroup('owner') &&
            ! in_array('owner', $attributes['groups'] ?? [])
        ) {
            $this->addError('error', RoleErrors::OWNER_NEED);
        }

        // cannot have more than 1 role with the "owner" group
        if (
            in_array('owner', $attributes['groups'] ?? []) &&
            Role::query()->forGroup('owner')->whereNot('id', $role->id)->count() > 0
        ) {
            $this->addError('error', RoleErrors::OWNER_GROUP);
        }
    }
}

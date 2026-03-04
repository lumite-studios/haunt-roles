<?php

namespace Haunt\Roles\Actions;

use Haunt\Common\Extend\Action;
use Haunt\Roles\Models\Role;

class CreateRole extends Action
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('create', Role::class);
    }

    public function rules(): array
    {
        return [
            'name' => RoleValidation::name(['required']),
            'description' => RoleValidation::description(),
            'color' => RoleValidation::color(),
            'groups' => RoleValidation::groups(),
        ];
    }

    public function handle(array $attributes): Role
    {
        $validated = $this->validate($attributes);

        return Role::create($validated);
    }

    protected function errors(array $attributes): void
    {
        // cannot have more than 1 role with the "owner" group
        if (collect($attributes['groups'] ?? [])->contains('owner')) {
            if (Role::query()->forGroup('owner')->count() > 0) {
                $this->addError('error', RoleErrors::OWNER_GROUP);
            }
        }
    }
}

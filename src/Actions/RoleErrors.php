<?php

namespace Haunt\Roles\Actions;

class RoleErrors
{
    const OWNER_NEED = 'There must be at least 1 role in the "owner" group.';
    const OWNER_GROUP = 'Can only have 1 role in the "owner" group.';
}

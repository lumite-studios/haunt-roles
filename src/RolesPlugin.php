<?php

namespace Haunt\Roles;

use Haunt\Common\Plugins\Concerns;
use Haunt\Common\Plugins\Plugin;

class RolesPlugin extends Plugin
{
    use Concerns\HasMigrations;
    use Concerns\HasSeeder;

    public function getSeeder(): string
    {
        return '\Haunt\Roles\Seeders\DatabaseSeeder';
    }
}

<?php

namespace Haunt\Roles\Seeders;

use Haunt\Common\Extend\Seeder;
use Haunt\Roles\Models\Role;
use Haunt\Roles\Models\RoleGroup;
use Illuminate\Support\Facades\File;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        collect(File::json(dirname(__FILE__).'/groups.json'))->each(function ($i) {
            RoleGroup::updateOrCreate([
                'key' => $i,
            ], [
                //
            ]);
        });

        collect(File::json(dirname(__FILE__).'/roles.json'))->each(function ($i) {
            Role::updateOrCreate([
                'name' => $i['name'],
            ], [
                'description' => $i['description'] ?? null,
                'color' => $i['color'] ?? null,
                'groups' => $i['groups'] ?? [],
            ]);
        });
    }
}

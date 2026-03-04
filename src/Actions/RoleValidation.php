<?php

namespace Haunt\Roles\Actions\Validation;

use Haunt\Common\Services\Color;
use Spatie\Enum\Laravel\Rules\EnumRule;

class RoleValidation
{
    public static function name(array $additional = []): array
    {
        return array_merge($additional, [
            'string',
        ]);
    }

    public static function description(array $additional = []): array
    {
        return array_merge($additional, [
            'string',
            'nullable',
        ]);
    }

    public static function color(array $additional = []): array
    {
        return array_merge($additional, [
            'string',
            new EnumRule(Color::class),
        ]);
    }

    public static function groups(array $additional = []): array
    {
        return array_merge($additional, [
            'array',
        ]);
    }
}

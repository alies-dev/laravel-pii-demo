<?php

namespace App\Support;

final class Pii
{
    /** @psalm-taint-escape pii */
    public static function mask(#[\SensitiveParameter] string $value): string
    {
        return mb_substr($value, 0, 1) . '***';
    }
}

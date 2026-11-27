<?php

namespace App\Support;

/**
 * Admin lists: number of records per page, chosen with the
 * "Show [10 / 25 / 50 / 100] entries" box (?per_page=25).
 */
class ListPerPage
{
    public const OPTIONS = [10, 25, 50, 100];

    public const DEFAULT = 10;

    public static function get(): int
    {
        $value = (int) request()->query('per_page', self::DEFAULT);

        return in_array($value, self::OPTIONS, true) ? $value : self::DEFAULT;
    }
}

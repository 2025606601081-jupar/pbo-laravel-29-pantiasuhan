<?php

namespace App\Support;

use DateTimeImmutable;
use DateTimeInterface;

final class OrphanageHelper
{
    private function __construct()
    {
    }

    public static function childCode(int $id): string
    {
        return 'PA-'.str_pad((string) $id, 5, '0', STR_PAD_LEFT);
    }

    public static function age(string|DateTimeInterface $birthDate): int
    {
        $date = is_string($birthDate)
            ? new DateTimeImmutable($birthDate)
            : DateTimeImmutable::createFromInterface($birthDate);

        return $date->setTime(0, 0)->diff(new DateTimeImmutable('today'))->y;
    }

    public static function careGroup(string|DateTimeInterface $birthDate): string
    {
        return self::age($birthDate) < 6 ? 'toddler' : 'school_age';
    }
}

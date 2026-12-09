<?php

namespace App\Domain\FosterChildren;

class SchoolAgeChild extends FosterChild
{
    public function age(): int
    {
        return $this->birthDate->setTime(0, 0)->diff(new \DateTimeImmutable('today'))->y;
    }

    public function careGroup(): string
    {
        return 'school_age';
    }
}

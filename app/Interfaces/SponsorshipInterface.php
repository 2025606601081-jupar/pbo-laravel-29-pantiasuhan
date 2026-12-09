<?php

namespace App\Interfaces;

interface SponsorshipInterface
{
    public function monthlySponsorshipTarget(): int;

    public function sponsorshipCategory(): string;
}

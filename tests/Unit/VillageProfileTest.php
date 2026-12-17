<?php

namespace Tests\Unit;

use App\Models\VillageProfile;
use PHPUnit\Framework\TestCase;

class VillageProfileTest extends TestCase
{
    public function test_area_hectares_use_indonesian_decimal_format_without_trailing_zeroes(): void
    {
        $profile = new VillageProfile();
        $profile->area_hectares = 531.20;

        $this->assertSame('531,2', $profile->formattedAreaHectares());

        $profile->area_hectares = 531.00;

        $this->assertSame('531', $profile->formattedAreaHectares());
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'district', 'regency', 'province', 'address', 'map_url', 'service_hours', 'history', 'vision', 'mission', 'geography', 'potential', 'area_hectares', 'hamlet_count', 'population_count', 'family_count', 'headman_name', 'headman_position', 'headman_period', 'headman_greeting', 'headman_photo'])]
class VillageProfile extends Model
{
    public function formattedAreaHectares(): string
    {
        return rtrim(rtrim(number_format((float) $this->area_hectares, 2, ',', '.'), '0'), ',');
    }
}

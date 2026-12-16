<?php

namespace App\Imports;

use App\Models\Cities;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;


class CityImport implements ToModel, WithHeadingRow
{
    public function model(array $row): Model | array | null
    {
        return new Cities([
            'city_id' => $row['city_id'],
            'province_id' => $row['province_id'],
            'country_id' => $row['country_id'],
            'city_name' => $row['city_name'],
            'city_type' => $row['city_type'],
            'created_at' => Carbon::now(
                'Asia/Jakarta'
            ),
            'updated_at' => NULL
        ]);
    }
}

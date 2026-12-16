<?php

namespace App\Imports;

use App\Models\Provinces;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;


class ProvinceImport implements ToModel, WithHeadingRow
{
    public function model(array $row): Model | array | null
    {
        return new Provinces([
            'province_id' => $row['province_id'],
            'country_id' => $row['country_id'],
            'province_name' => $row['province_name'],
            'created_at' => Carbon::now(
                'Asia/Jakarta'
            ),
            'updated_at' => NULL
        ]);
    }
}

<?php

namespace App\Imports;

use App\Models\Countries;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;


class CountryImport implements ToModel, WithHeadingRow
{
    public function model(array $row): Model | array | null
    {
        return new Countries([
            'country_id' => $row['country_id'],
            'country_name' => $row['country_name'],
            'country_flag' => $row['country_flag'],
            'country_code' => $row['country_code'],
            'created_at' => Carbon::now(
                'Asia/Jakarta'
            ),
            'updated_at' => NULL
        ]);
    }
}

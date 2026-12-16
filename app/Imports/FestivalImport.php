<?php

namespace App\Imports;

use App\Models\Festivals;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;


class FestivalImport implements ToModel, WithHeadingRow
{
    public function model(array $row): Model | array | null
    {
        return new Festivals([
            'festival_id' => $row['festival_id'],
            'festival_name' => $row['festival_name'],
            'festival_desc' => $row['festival_desc'],
            'created_at' => Carbon::now(
                'Asia/Jakarta'
            ),
            'updated_at' => NULL,
        ]);
    }
}

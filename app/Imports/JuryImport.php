<?php

namespace App\Imports;

use App\Models\Juries;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;


class JuryImport implements ToModel, WithHeadingRow
{
    public function model(array $row): Model | array | null
    {
        return new Juries([
            'jury_id' => $row['jury_id'],
            'jury_name' => $row['jury_name'],
            'country_id' => $row['country_id'],
            'jury_photo' => $row['jury_photo'],
            'created_at' => Carbon::now(
                'Asia/Jakarta'
            ),
            'updated_at' => NULL
        ]);
    }
}

<?php

namespace App\Imports;

use App\Models\RoundTypes;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;


class RoundTypeImport implements ToModel, WithHeadingRow
{
    public function model(array $row): Model | array | null
    {
        return new RoundTypes([
            'roundtype_id' => $row['roundtype_id'],
            'roundtype_name' => $row['roundtype_name'],
            'created_at' => Carbon::now(
                'Asia/Jakarta'
            ),
            'updated_at' => NULL,
        ]);
    }
}

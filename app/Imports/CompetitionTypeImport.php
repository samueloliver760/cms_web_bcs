<?php

namespace App\Imports;

use App\Models\CompetitionTypes;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;


class CompetitionTypeImport implements ToModel, WithHeadingRow
{
    public function model(array $row): Model | array | null
    {
        return new CompetitionTypes([
            'comptype_id' => $row['comptype_id'],
            'comtype_name' => $row['comtype_name'],
            'is_grandprix' => $row['is_grandprix'],
            'is_championship' => $row['is_championship'],
            'created_at' => Carbon::now(
                'Asia/Jakarta'
            ),
            'updated_at' => NULL,
        ]);
    }
}

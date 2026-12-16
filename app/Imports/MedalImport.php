<?php

namespace App\Imports;

use App\Models\Medals;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;


class MedalImport implements ToModel, WithHeadingRow
{
    public function model(array $row): Model | array | null
    {
        return new Medals([
            'medal_id' => $row['medal_id'],
            'medal_name' => $row['medal_name'],
            'score_format' => $row['score_format'],
            'score_lower' => $row['score_lower'],
            'score_higher' => $row['score_higher'],
            'created_at' => Carbon::now(
                'Asia/Jakarta'
            ),
            'updated_at' => NULL
        ]);
    }
}

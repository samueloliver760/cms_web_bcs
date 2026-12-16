<?php

namespace App\Imports;

use App\Models\Scores;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class ScoreImport implements ToModel, WithHeadingRow
{
    public function model(array $row): Model | array | null
    {
        return new Scores([
            'score_id' => $row['score_id'],
            'parcat_id' => $row['parcat_id'],
            'final_score' => $row['final_score'],
            'medal_id' => $row['medal_id'],
            'is_woc' => $row['is_woc'],
            'is_coc' => $row['is_coc'],
            'created_at' => Carbon::now(
                'Asia/Jakarta'
            ),
            'updated_at' => NULL

        ]);
    }
}

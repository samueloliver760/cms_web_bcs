<?php

namespace App\Imports;

use App\Models\CategoryCompetitions;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;


class CategoryCompetitionImport implements ToModel, WithHeadingRow
{
    public function model(array $row): Model | array | null
    {
        return new CategoryCompetitions([
            'catcomp_id' => $row['catcomp_id'],
            'category_id' => $row['category_id'],
            'competition_id' => $row['competition_id'],
            'awarding_order' => $row['awarding_order'],
            'roundtype_id' => $row['roundtype_id'] ? $row['roundtype_id'] : 'RT-0001',
            'created_at' => Carbon::now(
                'Asia/Jakarta'
            ),
            'updated_at' => NULL
        ]);
    }
}

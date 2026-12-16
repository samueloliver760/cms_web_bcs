<?php

namespace App\Imports;

use App\Models\JuryCompetition;
use App\Models\JuryCompetitions;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;


class JuryCompetitionImport implements ToModel, WithHeadingRow
{
    public function model(array $row): Model | array | null
    {
        return new JuryCompetitions([
            'jury_comp_id' => $row['jury_comp_id'],
            'jury_id' => $row['jury_id'],
            'competition_id' => $row['competition_id'],
            'is_active' => $row['is_active'],
            'created_at' => Carbon::now(
                'Asia/Jakarta'
            ),
            'updated_at' => NULL
        ]);
    }
}

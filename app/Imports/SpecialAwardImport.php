<?php

namespace App\Imports;

use App\Models\SpecialAwards;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class SpecialAwardImport implements ToModel, WithHeadingRow
{
    public function model(array $row): Model | array | null
    {
        return new SpecialAwards([
            'sa_id' => $row['specialaward_id'],
            'sa_winner' => $row['specialaward_winner'],
            'competition_id' => $row['competition_id'],
            'choir' => $row['choir_name'],
            'award_id' => $row['award_id'],
            'created_at' => Carbon::now(
                'Asia/Jakarta'
            ),
            'updated_at' => NULL
        ]);
    }
}

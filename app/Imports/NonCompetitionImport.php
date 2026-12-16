<?php

namespace App\Imports;

use App\Models\EventFesitvals;
use App\Models\NonCompetitions;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;


class NonCompetitionImport implements ToModel, WithHeadingRow
{
    public function model(array $row): Model | array | null
    {
        return new NonCompetitions([
            'noncompe_id' => $row['noncompe_id'],
            'evfestival_id' => $row['evfestival_id'],
            'participant_id' => $row['participant_id'],
            'conductor_id' => $row['conductor_id'],
            'song1_title' => $row['song1_title'],
            'song1_composer' => $row['song1_composer'],
            'song2_title' => $row['song2_title'],
            'song2_composer' => $row['song2_composer'],
            'order' => $row['order'],
            'is_active' => $row['is_active'],
            'created_at' => Carbon::now(
                'Asia/Jakarta'
            ),
            'updated_at' => NULL,
        ]);
    }
}

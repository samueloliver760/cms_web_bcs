<?php

namespace App\Imports;

use App\Models\Competitions;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;


class CompetitionImport implements ToModel, WithHeadingRow
{
    public function model(array $row): Model | array | null
    {
        return new Competitions([
            'competition_id' => $row['competition_id'],
            'competition_fullname' => $row['competition_fullname'],
            'competition_slug' => $row['competition_slug'],
            'competition_year' => $row['competition_year'],
            'competition_start' => Carbon::createFromFormat('d-m-Y', $row['competition_start'])->format('Y-m-d'),
            'competition_end' => Carbon::createFromFormat('d-m-Y', $row['competition_end'])->format('Y-m-d'),
            'is_finished' => $row['is_finished'],
            'competition_website' => $row['competition_website'],
            'is_active' => $row['is_active'],
            'created_at' => Carbon::now(
                'Asia/Jakarta'
            ),
            'updated_at' => NULL
        ]);
    }
}

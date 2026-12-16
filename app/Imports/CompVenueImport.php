<?php

namespace App\Imports;

use App\Models\CompetitionVenues;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;


class CompVenueImport implements ToModel, WithHeadingRow
{
    public function model(array $row): Model | array | null
    {
        return new CompetitionVenues([
            'compvenue_id' => $row['compvenue_id'],
            'competition_id' => $row['competition_id'],
            'venue_id' => $row['venue_id'],
            'venue_status' => $row['venue_status'],
            'created_at' => Carbon::now(
                'Asia/Jakarta'
            ),
            'updated_at' => NULL,
        ]);
    }
}

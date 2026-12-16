<?php

namespace App\Imports;

use App\Models\Participants;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;


class ParticipantImport implements ToModel, WithHeadingRow
{
    public function model(array $row): Model | array | null
    {
        return new Participants([
            'participant_id' => $row['participant_id'],
            'participant_name' => $row['participant_name'],
            'city_id' => $row['city_id'],
            'created_at' => Carbon::now(
                'Asia/Jakarta'
            ),
            'updated_at' => NULL
        ]);
    }
}

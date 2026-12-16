<?php

namespace App\Imports;

use App\Models\Awards;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;


class AwardImport implements ToModel, WithHeadingRow
{
    public function model(array $row): Model | array | null
    {
        return new Awards([
            'award_id' => $row['award_id'],
            'award_name' => $row['award_name'],
            'created_at' => Carbon::now(
                'Asia/Jakarta'
            ),
            'updated_at' => NULL,
        ]);
    }
}

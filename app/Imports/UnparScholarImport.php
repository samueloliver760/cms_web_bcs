<?php

namespace App\Imports;

use App\Models\UnparScholarships;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;


class UnparScholarImport implements ToModel, WithHeadingRow
{
    public function model(array $row): Model | array | null
    {
        return new UnparScholarships([
            'scholarship_id' => $row['scholarship_id'],
            'parcat_id' => $row['parcat_id'],
            'scholarship_value' => $row['scholarship_value'],
            'created_at' => Carbon::now(
                'Asia/Jakarta'
            ),
            'updated_at' => NULL
        ]);
    }
}

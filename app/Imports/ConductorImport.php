<?php

namespace App\Imports;

use App\Models\Conductors;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;


class ConductorImport implements ToModel, WithHeadingRow
{
    public function model(array $row): Model | array | null
    {
        return new Conductors([
            'conductor_id' => $row['conductor_id'],
            'conductor_name' => $row['conductor_name'],
            'created_at' => Carbon::now(
                'Asia/Jakarta'
            ),
            'updated_at' => NULL
        ]);
    }
}

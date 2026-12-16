<?php

namespace App\Imports;

use App\Models\EducationPrograms;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class EduproImport implements ToModel, WithHeadingRow
{
    public function model(array $row): Model | array | null
    {
        return new EducationPrograms([
            'edupro_id' => $row['edupro_id'],
            'edupro_name' => $row['edupro_name'],
            'edupro_desc' => $row['edupro_desc'],
            'is_participant' => $row['is_participant'],
            'is_public' => $row['is_public'],
            'created_at' => Carbon::now(
                'Asia/Jakarta'
            ),
            'updated_at' => NULL,
        ]);
    }
}

<?php

namespace App\Imports;

use App\Models\EventEdupros;
use App\Models\EventFesitvals;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;


class EventEduproImport implements ToModel, WithHeadingRow
{
    public function model(array $row): Model | array | null
    {
        return new EventEdupros([
            'evedupro_id' => $row['evedupro_id'],
            'competition_id' => $row['competition_id'],
            'edupro_id' => $row['edupro_id'],
            'edupro_date' => Carbon::createFromFormat('d-m-Y', $row['edupro_date'])->format('Y-m-d'),
            'edupro_time' => is_numeric($row['edupro_time'])
                ? Carbon::instance(Date::excelToDateTimeObject($row['edupro_time']))->format('H:i:s')
                : Carbon::parse($row['edupro_time'])->format('H:i:s'),
            'evedupro_desc' => $row['evedupro_desc'],
            'edupro_venue' => $row['edupro_venue'],
            'venue_room' => $row['venue_room'],
            'is_active' => $row['is_active'],
            'created_at' => Carbon::now(
                'Asia/Jakarta'
            ),
            'updated_at' => NULL,
        ]);
    }
}

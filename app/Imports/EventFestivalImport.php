<?php

namespace App\Imports;

use App\Models\EventFesitvals;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;


class EventFestivalImport implements ToModel, WithHeadingRow
{
    public function model(array $row): Model | array | null
    {
        return new EventFesitvals([
            'evfestival_id' => $row['evfestival_id'],
            'competition_id' => $row['competition_id'],
            'festival_id' => $row['festival_id'],
            'festival_date' => Carbon::createFromFormat('d-m-Y', $row['festival_date'])->format('Y-m-d'),
            'festival_time' => is_numeric($row['festival_time'])
                ? Carbon::instance(Date::excelToDateTimeObject($row['festival_time']))->format('H:i:s')
                : Carbon::parse($row['festival_time'])->format('H:i:s'),
            'evfestival_desc' => $row['evfestival_desc'],
            'festival_venue' => $row['festival_venue'],
            'venue_room' => $row['venue_room'],
            'is_active' => $row['is_active'],
            'created_at' => Carbon::now(
                'Asia/Jakarta'
            ),
            'updated_at' => NULL,
        ]);
    }
}

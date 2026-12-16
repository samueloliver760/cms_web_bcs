<?php

namespace App\Imports;

use App\Models\EducationPrograms;
use App\Models\EventSchedules;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class EventScheduleImport implements ToModel, WithHeadingRow
{
    public function model(array $row): Model | array | null
    {
        return new EventSchedules([
            'eventschedule_id' => $row['eventschedule_id'],
            'schedule_name' => $row['schedule_name'],
            'schedule_desc' => $row['schedule_desc'],
            'competition_id' => $row['competition_id'],
            'venue_room' => $row['venue_room'],
            'schedule_date' => Carbon::createFromFormat('d-m-Y', $row['schedule_date'])->format('Y-m-d'),
            'start_time' => is_numeric($row['start_time'])
                ? Carbon::instance(Date::excelToDateTimeObject($row['start_time']))->format('H:i:s')
                : Carbon::parse($row['start_time'])->format('H:i:s'),
            'end_time' => is_numeric($row['end_time'])
                ? Carbon::instance(Date::excelToDateTimeObject($row['end_time']))->format('H:i:s')
                : Carbon::parse($row['end_time'])->format('H:i:s'),
            'is_active' => $row['is_active'],
            'event_venue' => $row['event_venue'],
            'schedule_type' => $row['schedule_type'],
            'created_at' => Carbon::now(
                'Asia/Jakarta'
            ),
            'updated_at' => NULL,
        ]);
    }
}

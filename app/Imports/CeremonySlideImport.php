<?php

namespace App\Imports;

use App\Models\CeremonySlides;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;


class CeremonySlideImport implements ToModel, WithHeadingRow
{
    public function model(array $row): Model | array | null
    {
        return new CeremonySlides([
            'ceremony_slide_id' => $row['ceremony_slide_id'],
            'event_schedule_id' => $row['event_schedule_id'],
            'slide_type' => $row['slide_type'],
            'header' => $row['header'],
            'performer_name' => $row['performer_name'],
            'speaker_name' => $row['speaker_name'],
            'speaker_position' => $row['speaker_position'],
            'province_name' => $row['province_name'],
            'choir_name' => $row['choir_name'],
            'from' => $row['from'],
            'conductor' => $row['conductor'],
            'slide_order' => $row['slide_order'],
            'image_url' => $row['image_url'],
            'created_at' => Carbon::now(
                'Asia/Jakarta'
            ),
            'updated_at' => NULL
        ]);
    }
}

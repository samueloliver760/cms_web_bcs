<?php

namespace App\Imports;

use App\Models\Songs;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;


class SongImport implements ToModel, WithHeadingRow
{
    public function model(array $row): Model | array | null
    {
        return new Songs([
            'song_id' => $row['song_id'],
            'parcat_id' => $row['parcat_id'],
            'song1_title' => $row['song1_title'],
            'song1_composer' => $row['song1_composer'],
            'song2_title' => $row['song2_title'] ? $row['song2_title'] : NULL,
            'song2_composer' => $row['song2_composer'] ? $row['song2_composer'] : NULL,
            'created_at' => Carbon::now(
                'Asia/Jakarta'
            ),
            'updated_at' => NULL
        ]);
    }
}

<?php

namespace App\Imports;

use App\Models\CeremonySongPrograms;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;


class CeremonySlideSongImport implements ToModel, WithHeadingRow
{
    public function model(array $row): Model | array | null
    {
        return new CeremonySongPrograms([
            'ceremony_sp_id' => $row['ceremony_sp_id'],
            'ceremony_slide_id' => $row['ceremony_slide_id'],
            'song_title' => $row['song_title'],
            'song_composer' => $row['song_composer'],
            'song_order' => $row['song_order'],
            'created_at' => Carbon::now(
                'Asia/Jakarta'
            ),
            'updated_at' => NULL
        ]);
    }
}

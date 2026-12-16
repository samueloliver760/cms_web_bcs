<?php

namespace App\Imports;

use App\Models\ParticipantCategories;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;


class ParcatImport implements ToModel, WithHeadingRow
{
    public function model(array $row): Model | array | null
    {
        return new ParticipantCategories([
            'parcat_id' => $row['parcat_id'],
            'register_id' => $row['register_id'] ? $row['register_id'] : NULL,
            'participant_id' => $row['participant_id'],
            'conductor_id' => $row['conductor_id'] ? $row['conductor_id'] : NULL,
            'competition_id' => $row['competition_id'],
            'category_id' => $row['category_id'] ? $row['category_id'] : NULL,
            'roundtype_id' => $row['roundtype_id'],
            'perform_order' => $row['perform_order'] ? $row['perform_order'] : NULL,
            'is_to_grandprix' => $row['is_to_grandprix'] ? $row['is_to_grandprix'] : NULL,
            'is_to_championship' => $row['is_to_championship'] ? $row['is_to_championship'] : NULL,
            'is_gp_winner' => $row['is_gp_winner'] ? $row['is_gp_winner'] : NULL,
            'is_active' => $row['is_active'],
            'is_complete' => $row['is_complete'],
            'comptype_id' => $row['comptype_id'],
            'conductor_sub' => $row['conductor_sub'] ? $row['conductor_sub'] : NULL,
            'schedule_id' => $row['schedule_id'] ? $row['schedule_id'] : NULL,
            'created_at' => Carbon::now(
                'Asia/Jakarta'
            ),
            'updated_at' => NULL
        ]);
    }
}

<?php

namespace App\Imports;

use App\Models\EventEduproParticipants;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class EduproParticipantImport implements ToModel, WithHeadingRow
{
    public function model(array $row): Model | array | null
    {
        $rawParticipantId = $row['participant_id'] ?? null;
        $participantArray = !empty($rawParticipantId)
            ? array_values(array_filter(array_map('trim', explode(',', $rawParticipantId))))
            : [];

        $rawJuryId = $row['jury_id'] ?? null;
        $juryArray = !empty($rawJuryId)
            ? array_values(array_filter(array_map('trim', explode(',', $rawJuryId))))
            : [];

        return new EventEduproParticipants([
            'edupropar_id' => $row['edupropar_id'],
            'participant_id' => $participantArray,
            'jury_id' => $juryArray,
            'evedupro_id' => $row['evedupro_id'],
            'created_at' => Carbon::now(
                'Asia/Jakarta'
            ),
            'updated_at' => NULL,
        ]);
    }
}

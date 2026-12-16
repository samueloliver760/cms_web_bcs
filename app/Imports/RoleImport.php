<?php

namespace App\Imports;

use App\Models\Roles;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;


class RoleImport implements ToModel, WithHeadingRow
{
    public function model(array $row): Model | array | null
    {
        return new Roles([
            'role_id' => $row['role_id'],
            'role_name' => $row['role_name'],
            'role_display' => $row['role_display'],
            'role_desc' => $row['role_desc'],
            'created_at' => Carbon::now(
                'Asia/Jakarta'
            ),
            'updated_at' => NULL
        ]);
    }
}

<?php

namespace App\Imports;

use App\Models\Categories;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class CategoryImport implements ToModel, WithHeadingRow
{
    public function model(array $row): Model | array | null
    {
        return new Categories([
            'category_id' => $row['category_id'],
            'comptype_id' => $row['comptype_id'],
            'category_name' => $row['category_name'],
            'description' => $row['description'],
            'alternative_desc' => $row['alternative_desc'],
            'category_code' => $row['category_code'],
            'table_code' => $row['table_code'],
            'created_at' => Carbon::now(
                'Asia/Jakarta'
            ),
            'updated_at' => NULL

        ]);
    }
}

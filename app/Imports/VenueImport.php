<?php

namespace App\Imports;

use App\Models\CompetitionVenues;
use App\Models\Venues;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;


class VenueImport implements ToModel, WithHeadingRow
{
    public function model(array $row): Model | array | null
    {
        $rawVenuePhotoId = $row['venue_photos'] ?? null;
        $venuePhotoArray = !empty($rawVenuePhotoId)
            ? array_values(array_filter(array_map('trim', explode(',', $rawVenuePhotoId))))
            : [];

        return new Venues([
            'venue_id' => $row['venue_id'],
            'venue_name' => $row['venue_name'],
            'city_id' => $row['city_id'],
            'venue_photos' => $venuePhotoArray,
            'venue_maps' => $row['venue_maps'],
            'venue_fulladdress' => $row['venue_fulladdress'],
            'venue_acronym' => $row['venue_acronym'],
            'created_at' => Carbon::now(
                'Asia/Jakarta'
            ),
            'updated_at' => NULL,
        ]);
    }
}

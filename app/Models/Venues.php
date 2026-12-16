<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Cities;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Venues extends Model
{
    protected $table = 'venues';
    protected $primaryKey = 'venue_id';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'venue_id',
        'venue_name',
        'city_id',
        'venue_photos',
        'venue_maps',
        'venue_fulladdress',
        'venue_acronym',
        'created_at',
        'updated_at'
    ];

    protected function venuePhotos(): Attribute
    {
        return Attribute::make(
            set: function ($value) {
                if (is_array($value)) {
                    return '{' . implode(',', array_map(function ($photo) {
                        return '"' . str_replace(
                            ['\\', '"'],
                            ['\\\\', '\\"'],
                            $photo
                        ) . '"';
                    }, $value)) . '}';
                }

                return $value;
            },

            get: function ($value) {
                if (!$value) {
                    return null;
                }

                return str_getcsv(
                    trim($value, '{}'),
                    ',',
                    '"'
                );
            }
        );
    }

    public function city()
    {
        return $this->belongsTo(Cities::class, 'city_id', 'city_id');
    }
}

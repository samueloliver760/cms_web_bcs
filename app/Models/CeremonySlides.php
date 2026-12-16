<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CeremonySlides extends Model
{
    protected $table = 'ceremony_slides';
    protected $primaryKey = 'ceremony_slide_id';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'ceremony_slide_id',
        'event_schedule_id',
        'header',
        'performer_name',
        'speaker_name',
        'speaker_position',
        'province_name',
        'choir_name',
        'from',
        'conductor',
        'slide_order',
        'slide_type',
        'image_url',
        'created_at',
        'updated_at'
    ];

    public function eventschedule()
    {
        return $this->belongsTo(EventSchedules::class, 'event_schedule_id', 'eventschedule_id');
    }
}

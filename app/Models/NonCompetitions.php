<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NonCompetitions extends Model
{
    protected $table = 'non_competitions';
    protected $primaryKey = 'noncompe_id';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'noncompe_id',
        'evfestival_id',
        'participant_id',
        'conductor_id',
        'song1_title',
        'song1_composer',
        'song2_title',
        'song2_composer',
        'order',
        'is_active',
        'created_at',
        'updated_at'
    ];
}

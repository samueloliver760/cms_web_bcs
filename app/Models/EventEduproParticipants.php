<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventEduproParticipants extends Model
{
    protected $table = 'edupro_participants';
    protected $primaryKey = 'edupropar_id';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'edupropar_id',
        'participant_id',
        'jury_id',
        'evedupro_id',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'participant_id' => 'array',
        'jury_id' => 'array'
    ];

    public function participant()
    {
        return $this->belongsTo(Participants::class, 'participant_id', 'participant_id');
    }

    public function jury()
    {
        return $this->belongsTo(Juries::class, 'jury_id', 'jury_id');
    }

    public function event_edupro()
    {
        return $this->belongsTo(EventEdupros::class, 'evedupro_id', 'evedupro_id');
    }
}

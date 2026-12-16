<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CeremonySongPrograms extends Model
{
    protected $table = 'ceremony_songprograms';
    protected $primaryKey = 'ceremony_sp_id';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'ceremony_sp_id',
        'ceremony_slide_id',
        'song_title',
        'song_composer',
        'song_order',
        'created_at',
        'updated_at'
    ];

    public function ceremonySlide()
    {
        return $this->belongsTo(CeremonySlides::class, 'ceremony_slide_id', 'ceremony_slide_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScoreFormats extends Model
{
    protected $table = 'score_formats';
    protected $primaryKey = 'scoreformat_id';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'scoreformat_id',
        'score_num',
        'created_at',
        'updated_at'
    ];
}

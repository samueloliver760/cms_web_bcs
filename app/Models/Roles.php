<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Roles extends Model
{
    protected $table = 'roles';
    protected $primaryKey = 'role_id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'role_id',
        'role_name',
        'role_display',
        'role_desc',
        'created_at',
        'updated_at',
    ];
}

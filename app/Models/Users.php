<?php

namespace App\Models;

use App\Models\Roles;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Traits\HasRoles;

class Users extends Authenticatable
{
    use CanResetPassword, Notifiable;
    use HasRoles;

    protected $guard_name = 'web';

    protected $table = 'users';
    protected $primaryKey = 'user_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'user_id',
        'user_name',
        'user_email',
        'user_role_id',
        'user_password',
        'user_is_suspended',
        'user_is_active',
        'created_at',
        'updated_at',
    ];

    public function role()
    {
        return $this->belongsTo(Roles::class, 'user_role_id', 'role_id');
    }

    public function getAuthPassword()
    {
        return $this->user_password;
    }

    public function setRole(Roles $role)
    {
        $this->syncRoles($role);

        $this->user_role_id = $role->role_id;

        $this->save();

        return $this;
    }

    public function getAuthPasswordName()
    {
        return 'user_password';
    }

    public function username()
    {
        return 'user_email';
    }

    public function getEmailForPasswordReset()
    {
        return $this->user_email;
    }

    public function getEmailAttribute()
    {
        return $this->attributes['user_email'];
    }

    public function setEmailAttribute($value)
    {
        $this->attributes['user_email'] = $value;
    }

    public function authorize($permission)
    {
        $rbac_on = config('rbac.on');

        $role = Roles::find($this->user_role_id);

        if (!$role) {
            return false;
        }

        $user_role_name = $role->role_id;
        $role_permissions = config('rbac.' . $user_role_name) ?? [];
        $role_permissions[] = 'home';

        if ($rbac_on) {
            if (!in_array($permission, $role_permissions)) {
                return false;
            }
        }

        return true;
    }
}

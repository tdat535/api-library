<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable implements JWTSubject
{
    use HasApiTokens, Notifiable;

    protected $primaryKey = 'user_id';
    protected $table = 'user';

    public $timestamps = true;
    const CREATED_AT = 'input_date';
    const UPDATED_AT = 'last_update';

    protected $fillable = [
        "username",
        "realname",
        "passwd",
        "2fa",
        "email",
        "user_type",
        "user_image",
        "social_media",
        "last_login",
        "last_login_ip",
        "groups",
        "admin_template",
        "forgot"
    ];

    protected $hidden = [
        'passwd',
    ];

    // // Đảm bảo phương thức này không bị xung đột với bất kỳ quan hệ nào
    public function setPasswdAttribute($password)
    {
        $this->attributes['passwd'] = Hash::make($password);
    }
    public function getAuthPassword()
    {
        return $this->passwd;
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }
}

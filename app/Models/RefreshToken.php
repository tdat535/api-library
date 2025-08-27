<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RefreshToken extends Model
{
    use HasFactory;
    protected $table = 'refresh_token';
    protected $primaryKey = 'refresh_token';
    public $incrementing = false;

    public $timestamps = true;
    const CREATED_AT = 'input_date';
    const UPDATED_AT = 'last_update';
    protected $fillable = [
        'refresh_token',
        'expired',
        'user_id'
    ];
}

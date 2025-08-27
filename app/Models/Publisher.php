<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Publisher extends Model
{
    use HasFactory;
    protected $table = 'mst_publisher';
    protected $primaryKey = 'publisher_id';
    public $timestamps = true;
    const CREATED_AT = 'input_date';
    const UPDATED_AT = 'last_update';
    protected $fillable = [
        'publisher_name',
    ];
}

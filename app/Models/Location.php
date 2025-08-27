<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    protected $table = 'mst_location';

    public $incrementing = false;
    protected $primaryKey = 'location_id';

    public $timestamps = true;
    const CREATED_AT = 'input_date';
    const UPDATED_AT = 'last_update';


    protected $fillable = [
        'location_id',
        'location_name',
        'gmd_id',
        'is_locked'
    ];

    public function books()
    {
        return $this->hasMany(Item::class, 'location_id', 'location_id');
    }

    public function category()
    {
        return $this->hasOne(Gmd::class, 'gmd_id', 'gmd_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gmd extends Model
{
    use HasFactory;

    protected $table = 'mst_gmd';
    protected $primaryKey = 'gmd_id';
    public $timestamps = true;
    const CREATED_AT = 'input_date';
    const UPDATED_AT = 'last_update';
    protected $fillable = [
        'gmd_code',
        'gmd_name',
        'icon_image',
    ];

    public function books()
    {
        return $this->hasMany(Biblio::class, 'gmd_id', 'gmd_id');
    }

    public function locations()
    {
        return $this->hasMany(Location::class, 'gmd_id', 'gmd_id');
    }
}

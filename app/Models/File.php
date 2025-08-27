<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class File extends Model
{
    use HasFactory;
    protected $table = 'files';
    protected $primaryKey = 'file_id';

    public $timestamps = true;
    const CREATED_AT = 'input_date';
    const UPDATED_AT = 'last_update';

    protected $fillable = [
        'file_title',
        'file_name',
        'file_url',
        'file_dir',
        'mime_type',
        'file_desc',
        'file_key',
        'uploader_id',
    ];
}

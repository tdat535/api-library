<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Biblio extends Model
{
    use HasFactory;

    protected $table = 'biblio';
    protected $primaryKey = 'biblio_id';
    public $timestamps = true;
    const CREATED_AT = 'input_date';
    const UPDATED_AT = 'last_update';
    protected $fillable = [
        'gmd_id',
        'title',
        'sor',
        'edition',
        'isbn_issn',
        'publisher_id',
        'publish_year',
        'collation',
        'series_title',
        'call_number',
        'language_id',
        'source',
        'publish_place_id',
        'classification',
        'notes',
        'image',
        'file_att',
        'opac_hide',
        'promoted',
        'labels',
        'frequency_id',
        'spec_detail_info',
        'content_type_id',
        'media_type_id',
        'carrier_type_id',
        'uid',
        'is_locked'
    ];

    public function gmd()
    {
        return $this->belongsTo(Gmd::class, 'gmd_id', 'gmd_id');
    }

    public function publisher()
    {
        return $this->hasOne(
            Publisher::class,
            'publisher_id',
            'publisher_id'
        );
    }

    public function authors()
    {
        return $this->belongsToMany(
            Author::class,
            'biblio_author',
            'biblio_id',
            'author_id'
        );
    }

    public function attachment()
    {
        return $this->belongsToMany(
            File::class,
            'biblio_attachment',
            'biblio_id',
            'file_id'
        );
    }

    public function items()
    {
        return $this->hasMany(Item::class, 'biblio_id');
    }

    public function loaning()
    {
        return $this->hasManyThrough(Loan::class, Item::class, 'biblio_id', 'item_code', 'biblio_id', 'item_code')->where('is_return', 0);
    }

}

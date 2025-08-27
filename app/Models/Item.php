<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $table = 'item';
    protected $primaryKey = 'item_id';

    public $timestamps = true;
    const CREATED_AT = 'input_date';
    const UPDATED_AT = 'last_update';

    protected $fillable = [
        'biblio_id',
        'call_number',
        'coll_type_id',
        'item_code',
        'inventory_code',
        'received_date',
        'supplier_id',
        'order_no',
        'location_id',
        'order_date',
        'item_status_id',
        'site',
        'source',
        'invoice',
        'price',
        'price_currency',
        'invoice_date',
        'uid',
        'is_locked',
        'notes'
    ];

    public function biblio()
    {
        return $this->belongsTo(
            Biblio::class,
            'biblio_id',
            'biblio_id'
        );
    }

    public function onLoan()
    {
        return $this->hasMany(
            Loan::class,
            'item_code',
            'item_code'
        )->where('is_return', '=', 0);
    }

    public function onLoanCount()
    {
        return $this->hasMany(
            Loan::class,
            'item_code',
            'item_code'
        )->where('is_return', '=', 0)->count();
    }

    public function location()
    {
        return $this->hasOne(
            Location::class,
            'location_id',
            'location_id'
        );
    }

}

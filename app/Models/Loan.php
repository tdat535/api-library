<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $table = 'loan';
    protected $primaryKey = 'loan_id';

    public $timestamps = true;
    const CREATED_AT = 'input_date';
    const UPDATED_AT = 'last_update';

    protected $fillable = [
        'item_code',
        'member_id',
        'loan_date',
        'due_date',
        'renewed',
        'loan_rules_id',
        'actual',
        'is_lent',
        'is_return',
        'return_date',
        'uid',
        'notes'
    ];

    public function item()
    {
        return $this->hasOne(Item::class, 'item_code', 'item_code');
    }

    public function biblio()
    {
        return $this->hasOneThrough(
            Biblio::class,
            Item::class,
            'item_code',
            'biblio_id',
            'item_code',
            'biblio_id'
        );
    }

    public function member()
    {
        return $this
            ->belongsTo(Member::class, 'member_id');
    }

}

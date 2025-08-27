<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rule extends Model
{
    use HasFactory;

    protected $table = 'mst_loan_rules';
    protected $primaryKey = 'loan_rules_id';
    public $incrementing = false;
    public $timestamps = true;
    const CREATED_AT = 'input_date';
    const UPDATED_AT = 'last_update';

    protected $fillable = [
        'member_type_id',
        'coll_type_id',
        'gmd_id',
        'loan_limit',
        'loan_periode',
        'reborrow_limit',
        'fine_periode',
        'fine_each_day',
        'grace_periode',
    ];

}

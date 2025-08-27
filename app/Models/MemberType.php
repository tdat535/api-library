<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MemberType extends Model
{
    use HasFactory;

    protected $table = 'mst_member_type';
    protected $primaryKey = 'member_type_id';

    public $timestamps = true;
    const CREATED_AT = 'input_date';
    const UPDATED_AT = 'last_update';

    protected $fillable = [
        "member_type_name",
        "loan_limit",
        "loan_periode",
        "enable_reserve",
        "reserve_limit",
        "member_periode",
        "reborrow_limit",
        "fine_each_day",
        "grace_periode",
    ];

    public function member()
    {
        return $this->belongsTo(Member::class, 'member_type_id', 'member_type_id');
    }

    public function rules()
    {
        return $this->belongsTo(Rule::class, 'member_type_id', 'member_type_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $table = 'member';
    protected $primaryKey = 'member_id';
    public $incrementing = false;
    public $timestamps = true;
    const CREATED_AT = 'input_date';
    const UPDATED_AT = 'last_update';

    protected $fillable = [
        'member_id',
        'member_name',
        'gender',
        'class',
        'birth_date',
        'member_type_id',
        'member_address',
        'member_mail_address',
        'member_email',
        'postal_code',
        'inst_name',
        'is_new',
        'member_image',
        'pin',
        'member_phone',
        'member_fax',
        'member_since_date',
        'register_date',
        'expire_date',
        'member_notes',
        'is_pending',
        'mpasswd',
        'last_login',
        'last_login_ip',
        'is_locked'
    ];

    public function type()
    {
        return $this->hasOne(
            MemberType::class,
            'member_type_id',
            'member_type_id'
        );
    }

    public function onLoan()
    {
        return $this->hasMany(
            Loan::class,
            'member_id',
            'member_id'
        )->where('is_return', '=', 0);
    }

    public function onReturn()
    {
        return $this->hasMany(
            Loan::class,
            'member_id',
            'member_id'
        )->where('is_return', '=', 1);
    }

    public function loanHistory()
    {
        return $this->hasMany(
            Loan::class,
            'member_id',
            'member_id'
        );//->select(['biblio_id', 'loan_date as LoanDate', 'return_date as ReturnDate']);
    }


}

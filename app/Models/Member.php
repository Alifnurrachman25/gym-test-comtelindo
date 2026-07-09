<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [

        'membership_id',

        'name',

        'phone',

        'address',

        'join_date',

        'subscription_end_date',

        'status'

    ];

    protected $casts = [

        'join_date' => 'date',

        'subscription_end_date' => 'date'

    ];

    public function membership()
    {
        return $this->belongsTo(Membership::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function histories()
    {
        return $this->hasMany(MembershipHistory::class);
    }
}

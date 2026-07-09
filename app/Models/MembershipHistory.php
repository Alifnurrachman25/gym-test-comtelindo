<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MembershipHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'old_membership_id',
        'new_membership_id',
        'changed_at',
    ];

    protected $casts = [
        'changed_at' => 'datetime',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function oldMembership()
    {
        return $this->belongsTo(Membership::class, 'old_membership_id');
    }

    public function newMembership()
    {
        return $this->belongsTo(Membership::class, 'new_membership_id');
    }
}

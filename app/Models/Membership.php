<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Membership extends Model
{
    use HasFactory, softDeletes;

    protected $fillable = [
        'name',
        'description',
        'monthly_price',
    ];

    public function members()
    {
        return $this->hasMany(Member::class);
    }
}

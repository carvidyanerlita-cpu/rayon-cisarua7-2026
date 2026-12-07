<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemberAchievement extends Model
{
    protected $guarded = ['id'];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KasPayment extends Model
{
    protected $guarded = ['id'];

    public function period()
    {
        return $this->belongsTo(KasPeriod::class, 'kas_period_id');
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
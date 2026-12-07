<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KasPeriod extends Model
{
    protected $guarded = ['id'];

    public function payments()
    {
        return $this->hasMany(KasPayment::class);
    }
}
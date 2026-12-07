<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryLoan extends Model
{
    protected $guarded = ['id'];

    public function inventory()
    {
        return $this->belongsTo(Inventory::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
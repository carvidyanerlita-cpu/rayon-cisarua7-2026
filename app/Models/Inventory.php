<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $guarded = ['id'];

    public function loans()
    {
        return $this->hasMany(InventoryLoan::class);
    }
}
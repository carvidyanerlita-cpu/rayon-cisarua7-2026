<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KasExpense extends Model
{
    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function photocopy()
    {
        return $this->belongsTo(Photocopy::class);
    }
}
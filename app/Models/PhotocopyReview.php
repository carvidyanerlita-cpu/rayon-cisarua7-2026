<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotocopyReview extends Model
{
    protected $guarded = ['id'];

    public function photocopy()
    {
        return $this->belongsTo(Photocopy::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SanctionTask extends Model
{
    protected $guarded = ['id'];

    public function evidences()
    {
        return $this->hasMany(SanctionEvidence::class);
    }
}
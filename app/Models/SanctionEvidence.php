<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SanctionEvidence extends Model
{
    protected $guarded = ['id'];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function task()
    {
        return $this->belongsTo(SanctionTask::class, 'sanction_task_id');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
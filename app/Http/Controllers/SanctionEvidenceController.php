<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\SanctionEvidence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SanctionEvidenceController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'sanction_task_id' => ['required', 'exists:sanction_tasks,id'],
            'photo_proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp'],
        ]);

        // Upload foto bukti sesuai pola gramedia-mini
        if ($request->file('photo_proof')) {
            $file = $request->file('photo_proof');
            $fileName = time() . '_' . $file->getClientOriginalName();
            Storage::disk('public')->putFileAs('evidences', $file, $fileName);
            $validated['photo_proof'] = Storage::url('evidences/' . $fileName);
        }

        SanctionEvidence::create($validated);
        return redirect()->route('piket.index')->with('success', 'Bukti sanksi terkirim.');
    }

    public function verify(SanctionEvidence $evidence)
    {
        $evidence->update([
            'status' => 'disetujui',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        $member = Member::find($evidence->member_id);
        if ($member) {
            $member->update([
                'sanction_active' => false,
                'sanction_until' => null,
            ]);
        }

        return redirect()->route('piket.index')->with('success', 'Sanksi selesai diverifikasi.');
    }
}
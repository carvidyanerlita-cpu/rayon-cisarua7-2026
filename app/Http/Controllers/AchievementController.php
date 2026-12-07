<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\MemberAchievement;
use Illuminate\Http\Request;

class AchievementController extends Controller
{
    public function index()
    {
        $achievements = MemberAchievement::with('member')->latest()->get();
        $members = Member::orderBy('name')->get();

        return view('prestasi.index', compact('achievements', 'members'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'title' => ['required', 'string'],
            'points' => ['required', 'numeric', 'min:1'],
            'achieved_at' => ['required', 'date'],
        ]);

        MemberAchievement::create($validated);
        return redirect()->route('prestasi.index')->with('success', 'Prestasi siswa dicatat.');
    }

    public function destroy(MemberAchievement $achievement)
    {
        $achievement->delete();
        return redirect()->route('prestasi.index')->with('success', 'Data prestasi dihapus.');
    }
}
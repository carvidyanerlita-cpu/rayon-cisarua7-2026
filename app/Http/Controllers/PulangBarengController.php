<?php

namespace App\Http\Controllers;

use App\Models\PulangBareng;
use App\Models\PulangComment;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PulangBarengController extends Controller
{
    public function index(): View
    {
        $today = Carbon::now('Asia/Jakarta')->toDateString();

        $rombongan1600 = PulangBareng::whereDate('date', $today)
            ->where('jam_pulang', '16:00')
            ->oldest()
            ->get();

        $rombongan1730 = PulangBareng::whereDate('date', $today)
            ->where('jam_pulang', '17:30')
            ->oldest()
            ->get();

        $comments = PulangComment::whereDate('date', $today)
            ->latest()
            ->get();

        return view('pulang.index', compact('rombongan1600', 'rombongan1730', 'comments'));
    }

    public function join(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_name' => ['required', 'string', 'max:100'],
            'jam_pulang' => ['required', 'in:16:00,17:30'],
            'titik_kumpul' => ['required', 'string', 'max:150'],
            'tujuan' => ['required', 'string', 'max:150'],
        ]);

        $today = Carbon::now('Asia/Jakarta')->toDateString();

        if (Auth::check()) {
            PulangBareng::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'date' => $today,
                ],
                [
                    'student_name' => $validated['student_name'],
                    'jam_pulang' => $validated['jam_pulang'],
                    'titik_kumpul' => $validated['titik_kumpul'],
                    'tujuan' => $validated['tujuan'],
                ]
            );
        } else {
            PulangBareng::create([
                'user_id' => null,
                'student_name' => $validated['student_name'],
                'date' => $today,
                'jam_pulang' => $validated['jam_pulang'],
                'titik_kumpul' => $validated['titik_kumpul'],
                'tujuan' => $validated['tujuan'],
            ]);
        }

        return redirect()->route('pulang.index')->with('success', 'Berhasil terdaftar di rombongan pulang!');
    }

    public function cancel(int $id): RedirectResponse
    {
        $pulangBareng = PulangBareng::findOrFail($id);

        if (! Auth::check() || (! Auth::user()->isAdmin() && $pulangBareng->user_id !== Auth::id())) {
            abort(403);
        }

        $pulangBareng->delete();

        return redirect()->route('pulang.index')->with('success', 'Keikutsertaan rombongan dibatalkan.');
    }

    public function storeComment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'author_name' => ['required', 'string', 'max:100'],
            'traffic_status' => ['required', 'string', 'max:50'],
            'comment' => ['required', 'string', 'max:500'],
        ]);

        PulangComment::create([
            'author_name' => $validated['author_name'],
            'traffic_status' => $validated['traffic_status'],
            'date' => Carbon::now('Asia/Jakarta')->toDateString(),
            'comment' => $validated['comment'],
        ]);

        return redirect()->route('pulang.index')->with('success', 'Laporan lalu lintas dikirim!');
    }
}

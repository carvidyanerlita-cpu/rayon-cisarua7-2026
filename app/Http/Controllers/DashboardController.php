<?php

namespace App\Http\Controllers;

use App\Models\BkPost;
use App\Models\Member;
use App\Models\Photocopy;
use App\Models\PiketLog;
use App\Models\PulangBareng;
use App\Models\PulangComment;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $nowWib = Carbon::now('Asia/Jakarta');
        $today = $nowWib->toDateString();

        $totalMembers = Member::count();
        $pklMembersCount = Member::where('is_pkl', true)->count();
        $activeMembersCount = Member::where('is_pkl', false)->count();

        // Sanctioned members
        $sanctionedMembers = Member::where('sanction_active', true)
            ->orderBy('sanction_until', 'asc')
            ->get();
        $sanctionedCount = $sanctionedMembers->count();

        // Calculate attendance rate for today (from non-PKL piket logs)
        $totalLogs = PiketLog::whereDate('date', $today)
            ->whereHas('member', fn ($q) => $q->where('is_pkl', false))
            ->count();
        $hadirLogs = PiketLog::whereDate('date', $today)
            ->whereHas('member', fn ($q) => $q->where('is_pkl', false))
            ->where('status', 'Hadir')
            ->count();

        $attendanceRate = $totalLogs > 0 ? round(($hadirLogs / $totalLogs) * 100, 1) : 100.0;

        // Current Day Name in Indonesian (WIB)
        $daysMap = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            0 => 'Minggu',
        ];
        $currentDayIndo = $daysMap[$nowWib->dayOfWeek] ?? 'Senin';
        $todayPiketDay = in_array($currentDayIndo, ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'], true)
            ? $currentDayIndo
            : 'Senin';

        // Members scheduled for piket today with today's log
        $todayPiketMembers = Member::where('piket_day', $todayPiketDay)
            ->with(['piketLogs' => fn ($q) => $q->whereDate('date', $today)])
            ->orderBy('nis', 'asc')
            ->get();

        // Pulang Bareng overview for today (reset 00:00 WIB)
        $pulangCepatCount = PulangBareng::whereDate('date', $today)
            ->where('jam_pulang', '16:00')
            ->count();

        $pulangRegulerCount = PulangBareng::whereDate('date', $today)
            ->where('jam_pulang', '17:30')
            ->count();

        // Latest traffic update today (reset 00:00 WIB) & BK articles
        $latestComment = PulangComment::whereDate('date', $today)->latest()->first();
        $recentArticles = BkPost::articles()->latest()->take(3)->get();
        $photocopiesCount = Photocopy::count();

        return view('dashboard.index', compact(
            'totalMembers',
            'activeMembersCount',
            'pklMembersCount',
            'sanctionedCount',
            'sanctionedMembers',
            'attendanceRate',
            'currentDayIndo',
            'todayPiketDay',
            'todayPiketMembers',
            'pulangCepatCount',
            'pulangRegulerCount',
            'latestComment',
            'recentArticles',
            'photocopiesCount'
        ));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\PiketLog;
use App\Models\SanctionEvidence;
use App\Models\SanctionTask;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PiketController extends Controller
{
    public function index(Request $request): View
    {
        $selectedDate = $request->input('date', Carbon::now('Asia/Jakarta')->toDateString());
        $selectedDay = $request->input('day', 'Semua');

        $data = $this->buildPiketData($selectedDate, $selectedDay);

        $sanctionTasks = SanctionTask::orderBy('name')->get();
        $evidences = SanctionEvidence::with(['member', 'task', 'verifier'])
            ->latest()
            ->take(20)
            ->get();

        $loggedInMember = null;
        if (Auth::check()) {
            $user = Auth::user();
            $loggedInMember = Member::where('name', $user->name)->first();
            if (! $loggedInMember && str_ends_with($user->email, '@smkwikrama.sch.id')) {
                $slug = str_replace('@smkwikrama.sch.id', '', $user->email);
                $loggedInMember = Member::all()->first(fn ($m) => Str::slug($m->name, '') === $slug);
            }
        }

        return view('piket.index', array_merge($data, [
            'sanctionTasks' => $sanctionTasks,
            'evidences' => $evidences,
            'loggedInMember' => $loggedInMember,
        ]));
    }

    public function exportPdf(Request $request): Response
    {
        $selectedDate = $request->input('date', Carbon::now('Asia/Jakarta')->toDateString());
        $selectedDay = $request->input('day', 'Semua');

        $data = $this->buildPiketData($selectedDate, $selectedDay);
        $sanctionedMembers = Member::where('sanction_active', true)
            ->orderBy('sanction_until', 'asc')
            ->get();

        $pdf = Pdf::loadView('pdf.piket', array_merge($data, [
            'sanctionedMembers' => $sanctionedMembers,
            'printedAt' => Carbon::now('Asia/Jakarta')->translatedFormat('d F Y H:i') . ' WIB',
        ]))->setPaper('a4', 'portrait');

        return $pdf->download("rekap-piket-cisarua7-{$selectedDate}.pdf");
    }

    /**
     * Bangun data absensi piket, statistik, dan format WhatsApp yang sinkron 100% dengan tabel piket_logs.
     *
     * @return array<string, mixed>
     */
    private function buildPiketData(string $selectedDate, string $selectedDay): array
    {
        $query = Member::query()->with(['piketLogs' => function ($q) use ($selectedDate) {
            $q->whereDate('date', $selectedDate);
        }]);

        if ($selectedDay !== 'Semua') {
            $query->where('piket_day', $selectedDay);
        }

        $members = $query->orderBy('nis', 'asc')->get();

        $logsQuery = PiketLog::with('member')->whereDate('date', $selectedDate);
        if ($selectedDay !== 'Semua') {
            $logsQuery->whereHas('member', function ($q) use ($selectedDay) {
                $q->where('piket_day', $selectedDay);
            });
        }
        $logs = $logsQuery->get();

        $hadirList = [];
        $izinList = [];
        $sakitList = [];
        $alpaList = [];
        $pklList = [];

        foreach ($logs as $log) {
            $member = $log->member;
            if (! $member) {
                continue;
            }

            if ($log->status === 'PKL' || $member->is_pkl) {
                $pklList[] = "• {$member->name} ({$member->nis})";
            } elseif ($log->status === 'Hadir') {
                $hadirList[] = "• {$member->name} ({$member->nis})";
            } elseif ($log->status === 'Izin') {
                $note = $log->notes ? " - {$log->notes}" : '';
                $izinList[] = "• {$member->name} ({$member->nis}){$note}";
            } elseif ($log->status === 'Sakit') {
                $note = $log->notes ? " - {$log->notes}" : '';
                $sakitList[] = "• {$member->name} ({$member->nis}){$note}";
            } elseif ($log->status === 'Alpa') {
                $until = $member->sanction_until
                    ? Carbon::parse($member->sanction_until)->format('d M Y')
                    : 'Minggu Depan';
                $alpaList[] = "• {$member->name} ({$member->nis}) - [Sanksi 7 Hari Aktif s/d {$until}]";
            }
        }

        $hadirCount = count($hadirList);
        $izinCount = count($izinList);
        $sakitCount = count($sakitList);
        $alpaCount = count($alpaList);
        $pklCount = count($pklList);

        $totalActiveExpected = $hadirCount + $izinCount + $sakitCount + $alpaCount;
        $attendanceRate = $totalActiveExpected > 0 ? round(($hadirCount / $totalActiveExpected) * 100, 1) : 100;

        $formattedDate = Carbon::parse($selectedDate)->translatedFormat('l, d F Y');

        $waText = "*LAPORAN PIKET HARIAN RAYON CISARUA 7*\n";
        $waText .= "*SMK WIKRAMA BOGOR*\n";
        $waText .= "Tanggal: {$formattedDate}\n\n";

        $waText .= "*HADIR ({$hadirCount} Siswa)*:\n";
        $waText .= empty($hadirList) ? "- NIHIL\n" : implode("\n", $hadirList) . "\n";
        $waText .= "\n";

        $waText .= "*IZIN ({$izinCount} Siswa)*:\n";
        $waText .= empty($izinList) ? "- NIHIL\n" : implode("\n", $izinList) . "\n";
        $waText .= "\n";

        $waText .= "*SAKIT ({$sakitCount} Siswa)*:\n";
        $waText .= empty($sakitList) ? "- NIHIL\n" : implode("\n", $sakitList) . "\n";
        $waText .= "\n";

        $waText .= "*ALPA / SANKSI 7 HARI ({$alpaCount} Siswa)*:\n";
        $waText .= empty($alpaList) ? "- NIHIL\n" : implode("\n", $alpaList) . "\n";
        $waText .= "\n";

        $waText .= "*SEDANG PKL ({$pklCount} Siswa)*:\n";
        $waText .= empty($pklList) ? "- NIHIL\n" : implode("\n", $pklList) . "\n";
        $waText .= "\n";

        $waText .= "*Tingkat Kehadiran Aktif*: {$attendanceRate}%\n";
        $waText .= '_Dicatat oleh Pengurus Rayon Cisarua 7 - SMK Wikrama Bogor_';

        return compact(
            'members',
            'selectedDate',
            'selectedDay',
            'hadirCount',
            'izinCount',
            'sakitCount',
            'alpaCount',
            'pklCount',
            'attendanceRate',
            'waText'
        );
    }

    public function updateStatus(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'status' => ['required', 'in:Hadir,Izin,Sakit,Alpa,PKL'],
            'date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $member = Member::findOrFail($validated['member_id']);

        if ($member->is_pkl) {
            $validated['status'] = 'PKL';
            $validated['notes'] = $validated['notes'] ?? 'Sedang Praktek Kerja Lapangan (PKL)';
        }

        if (! $member->is_pkl && $validated['status'] === 'Alpa') {
            $member->sanction_active = true;
            $member->sanction_until = Carbon::parse($validated['date'])->addDays(7)->toDateString();
            $member->save();
        }

        $existingLog = PiketLog::where('member_id', $member->id)
            ->whereDate('date', $validated['date'])
            ->first();

        if ($existingLog) {
            $existingLog->update([
                'status' => $validated['status'],
                'notes' => $validated['notes'],
            ]);
        } else {
            PiketLog::create([
                'member_id' => $member->id,
                'date' => $validated['date'],
                'status' => $validated['status'],
                'notes' => $validated['notes'],
            ]);
        }

        $message = "Status piket {$member->name} berhasil diperbarui menjadi {$validated['status']}.";
        if (! $member->is_pkl && $validated['status'] === 'Alpa') {
            $message .= ' Sanksi piket 7 hari otomatis diaktifkan hingga ' . Carbon::parse($member->sanction_until)->format('d/m/Y') . '!';
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'member' => $member->fresh(),
            ]);
        }

        return back()->with('success', $message);
    }

    public function resolveSanction(Member $member): RedirectResponse
    {
        $member->update([
            'sanction_active' => false,
            'sanction_until' => null,
        ]);

        return back()->with('success', "Sanksi piket untuk {$member->name} telah dicabut/diselesaikan.");
    }
}

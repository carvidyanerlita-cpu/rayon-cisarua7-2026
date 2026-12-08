<?php

namespace App\Http\Controllers;

use App\Models\KasExpense;
use App\Models\KasPayment;
use App\Models\KasPeriod;
use App\Models\Member;
use App\Models\Photocopy;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class KasController extends Controller
{
    public function index()
    {
        $periods = KasPeriod::with('payments.member')->latest()->get();
        $payments = KasPayment::with(['member', 'period'])->latest()->get();
        $expenses = KasExpense::with(['user', 'photocopy'])->latest()->get();
        $members = Member::orderBy('name')->get();
        $photocopies = Photocopy::all();

        $totalPemasukan = KasPayment::where('status', 'lunas')->sum('amount_paid');
        $totalPengeluaran = KasExpense::sum('amount');
        $saldoKas = $totalPemasukan - $totalPengeluaran;

        return view('kas.index', compact(
            'periods', 'payments', 'expenses', 'members', 'photocopies',
            'totalPemasukan', 'totalPengeluaran', 'saldoKas'
        ));
    }

    public function storePeriod(Request $request)
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            abort(403, 'Hanya Admin yang dapat menambahkan periode kas.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string'],
            'amount' => ['required', 'numeric'],
            'due_date' => ['required', 'date'],
        ]);

        KasPeriod::create($validated);
        return redirect()->route('kas.index')->with('success', 'Periode kas ditambahkan.');
    }

    public function storePayment(Request $request)
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            abort(403, 'Hanya Admin yang dapat mencatat pembayaran kas.');
        }

        $validated = $request->validate([
            'kas_period_id' => ['required', 'exists:kas_periods,id'],
            'member_id' => ['required', 'exists:members,id'],
            'amount_paid' => ['required', 'numeric'],
        ]);

        KasPayment::updateOrCreate(
            [
                'kas_period_id' => $validated['kas_period_id'],
                'member_id' => $validated['member_id'],
            ],
            [
                'amount_paid' => $validated['amount_paid'],
                'status' => 'lunas',
                'paid_at' => now(),
                'verified_by' => Auth::id(),
            ]
        );

        return redirect()->route('kas.index')->with('success', 'Pembayaran kas dicatat.');
    }

    public function storeExpense(Request $request)
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            abort(403, 'Hanya Admin yang dapat mencatat pengeluaran kas.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string'],
            'amount' => ['required', 'numeric'],
            'expense_date' => ['required', 'date'],
            'photocopy_id' => ['nullable', 'exists:photocopies,id'],
            'note' => ['nullable', 'string'],
        ]);

        $validated['user_id'] = Auth::id();
        KasExpense::create($validated);

        return redirect()->route('kas.index')->with('success', 'Pengeluaran kas dicatat.');
    }

    public function destroyExpense($id)
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            abort(403, 'Hanya Admin yang dapat menghapus pengeluaran kas.');
        }

        $expense = KasExpense::findOrFail($id);
        $expense->delete();

        return redirect()->route('kas.index')->with('success', 'Catatan pengeluaran berhasil dihapus.');
    }

    public function exportPdf(): Response
    {
        $payments = KasPayment::with(['member', 'period'])->latest()->get();
        $expenses = KasExpense::with(['user', 'photocopy'])->latest()->get();

        $totalPemasukan = KasPayment::where('status', 'lunas')->sum('amount_paid');
        $totalPengeluaran = KasExpense::sum('amount');
        $saldoKas = $totalPemasukan - $totalPengeluaran;
        $printedAt = Carbon::now('Asia/Jakarta')->translatedFormat('d F Y H:i') . ' WIB';

        $pdf = Pdf::loadView('pdf.kas', compact(
            'payments',
            'expenses',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoKas',
            'printedAt'
        ))->setPaper('a4', 'portrait');

        return $pdf->download('laporan-kas-rayon-cisarua7.pdf');
    }
}
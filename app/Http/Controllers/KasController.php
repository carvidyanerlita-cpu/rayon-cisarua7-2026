<?php

namespace App\Http\Controllers;

use App\Models\KasExpense;
use App\Models\KasPayment;
use App\Models\KasPeriod;
use App\Models\Member;
use App\Models\Photocopy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KasController extends Controller
{
    public function index()
    {
        $periods = KasPeriod::with('payments.member')->latest()->get();
        $expenses = KasExpense::with(['user', 'photocopy'])->latest()->get();
        $members = Member::orderBy('name')->get();
        $photocopies = Photocopy::all();

        $totalPemasukan = KasPayment::where('status', 'lunas')->sum('amount_paid');
        $totalPengeluaran = KasExpense::sum('amount');
        $saldoKas = $totalPemasukan - $totalPengeluaran;

        return view('kas.index', compact(
            'periods', 'expenses', 'members', 'photocopies',
            'totalPemasukan', 'totalPengeluaran', 'saldoKas'
        ));
    }

    public function storePeriod(Request $request)
    {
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
        $validated = $request->validate([
            'title' => ['required', 'string'],
            'amount' => ['required', 'numeric'],
            'expense_date' => ['required', 'date'],
            'photocopy_id' => ['nullable', 'exists:photocopies,id'],
            'note' => ['nullable', 'string'],
        ]);

        $validated['user_id'] = Auth::id() ?? 1;
        KasExpense::create($validated);

        return redirect()->route('kas.index')->with('success', 'Pengeluaran kas dicatat.');
    }
}
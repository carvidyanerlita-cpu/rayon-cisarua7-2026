<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\InventoryLoan;
use App\Models\Member;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class InventoryController extends Controller
{
    public function index()
    {
        $inventories = Inventory::orderBy('name')->get();
        $loans = InventoryLoan::with(['inventory', 'member'])->latest()->get();
        $members = Member::orderBy('name')->get();

        return view('inventaris.index', compact('inventories', 'loans', 'members'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'unique:inventories,code'],
            'name' => ['required', 'string'],
            'stock' => ['required', 'numeric', 'min:1'],
            'condition' => ['required', 'in:baik,rusak_ringan,rusak_berat'],
        ]);

        Inventory::create($validated);
        return redirect()->route('inventaris.index')->with('success', 'Barang inventaris ditambahkan.');
    }

    public function storeLoan(Request $request)
    {
        $validated = $request->validate([
            'inventory_id' => ['required', 'exists:inventories,id'],
            'member_id' => ['required', 'exists:members,id'],
            'quantity' => ['required', 'numeric', 'min:1'],
            'loan_date' => ['required', 'date'],
        ]);

        $inventory = Inventory::findOrFail($validated['inventory_id']);
        if ($inventory->stock < $validated['quantity']) {
            return redirect()->route('inventaris.index')->with('error', 'Stok barang tidak mencukupi.');
        }

        InventoryLoan::create($validated);
        $inventory->decrement('stock', $validated['quantity']);

        return redirect()->route('inventaris.index')->with('success', 'Peminjaman barang dicatat.');
    }

    public function returnLoan(InventoryLoan $loan)
    {
        if ($loan->status === 'dipinjam') {
            $loan->update([
                'status' => 'dikembalikan',
                'return_date' => now(),
            ]);
            $loan->inventory->increment('stock', $loan->quantity);
        }

        return redirect()->route('inventaris.index')->with('success', 'Barang telah dikembalikan.');
    }

    public function exportPdf(): Response
    {
        $inventories = Inventory::orderBy('name')->get();
        $loans = InventoryLoan::with(['inventory', 'member'])->latest()->get();
        $printedAt = Carbon::now('Asia/Jakarta')->translatedFormat('d F Y H:i') . ' WIB';

        $pdf = Pdf::loadView('pdf.inventaris', compact(
            'inventories',
            'loans',
            'printedAt'
        ))->setPaper('a4', 'portrait');

        return $pdf->download('laporan-inventaris-rayon-cisarua7.pdf');
    }
}
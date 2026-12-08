<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $piketDay = $request->input('piket_day');
        $statusPkl = $request->input('is_pkl');
        $statusFilter = $request->input('status');

        $query = Member::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        if ($piketDay && $piketDay !== 'Semua') {
            $query->where('piket_day', $piketDay);
        }

        if ($statusFilter === 'aktif') {
            $query->where('is_pkl', false);
        } elseif ($statusFilter === 'pkl') {
            $query->where('is_pkl', true);
        } elseif ($statusFilter === 'sanksi') {
            $query->where('sanction_active', true);
        } elseif ($statusPkl !== null && $statusPkl !== '') {
            $query->where('is_pkl', (bool) $statusPkl);
        }

        $members = $query->orderBy('nis', 'asc')->paginate(15)->withQueryString();

        $totalMembers = Member::count();
        $totalPkl = Member::where('is_pkl', true)->count();
        $totalSanctioned = Member::where('sanction_active', true)->count();

        return view('members.index', compact(
            'members',
            'search',
            'piketDay',
            'statusPkl',
            'statusFilter',
            'totalMembers',
            'totalPkl',
            'totalSanctioned'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nis' => ['required', 'string', 'max:20', 'unique:members,nis'],
            'name' => ['required', 'string', 'max:100'],
            'piket_day' => ['required', 'in:Senin,Selasa,Rabu,Kamis,Jumat'],
            'is_pkl' => ['nullable', 'boolean'],
        ]);

        $validated['is_pkl'] = $request->boolean('is_pkl');

        $member = Member::create($validated);

        // Otomatis buatkan akun login siswa (email sekolah & password awal = NIS)
        $email = Str::slug($member->name, '') . '@smkwikrama.sch.id';
        User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $member->name,
                'password' => Hash::make($member->nis),
                'role' => 'siswa',
            ]
        );

        return redirect()->route('members.index')
            ->with('success', "Anggota {$member->name} berhasil ditambahkan & akun login ({$email}) telah dibuat.");
    }

    public function update(Request $request, Member $member): RedirectResponse
    {
        $validated = $request->validate([
            'nis' => ['required', 'string', 'max:20', Rule::unique('members')->ignore($member->id)],
            'name' => ['required', 'string', 'max:100'],
            'piket_day' => ['required', 'in:Senin,Selasa,Rabu,Kamis,Jumat'],
            'is_pkl' => ['nullable', 'boolean'],
            'sanction_active' => ['nullable', 'boolean'],
            'sanction_until' => ['nullable', 'date'],
        ]);

        $sanctionActive = $request->boolean('sanction_active');

        $validated['is_pkl'] = $request->boolean('is_pkl');
        $validated['sanction_active'] = $sanctionActive;

        if (! $sanctionActive) {
            $validated['sanction_until'] = null;
        } elseif (empty($validated['sanction_until'])) {
            $validated['sanction_until'] = Carbon::now('Asia/Jakarta')->addDays(7)->toDateString();
        }

        $member->update($validated);

        return redirect()->route('members.index')
            ->with('success', "Data {$member->name} berhasil diperbarui.");
    }

    public function destroy(Member $member): RedirectResponse
    {
        $name = $member->name;
        $member->delete();

        return redirect()->route('members.index')
            ->with('success', "Anggota {$name} berhasil dihapus dari data rayon.");
    }

    public function toggleSanction(Member $member): RedirectResponse
    {
        if ($member->sanction_active) {
            $member->update([
                'sanction_active' => false,
                'sanction_until' => null,
            ]);
            $msg = "Sanksi untuk {$member->name} dinonaktifkan.";
        } else {
            $member->update([
                'sanction_active' => true,
                'sanction_until' => Carbon::now('Asia/Jakarta')->addDays(7)->toDateString(),
            ]);
            $msg = "Sanksi 7 hari untuk {$member->name} diaktifkan.";
        }

        return back()->with('success', $msg);
    }

    public function togglePkl(Member $member): RedirectResponse
    {
        $member->is_pkl = ! $member->is_pkl;
        $member->save();

        $statusStr = $member->is_pkl ? 'Sedang PKL' : 'Aktif Sekolah';

        return back()->with('success', "Status {$member->name} diubah menjadi {$statusStr}.");
    }
}

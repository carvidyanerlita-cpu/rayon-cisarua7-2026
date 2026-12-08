<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        $member = Member::where('name', $user->name)->first();
        if (! $member && str_ends_with($user->email, '@smkwikrama.sch.id')) {
            $slug = str_replace('@smkwikrama.sch.id', '', $user->email);
            $member = Member::all()->first(fn ($m) => Str::slug($m->name, '') === $slug);
        }

        $words = preg_split('/\s+/', trim($user->name)) ?: [];
        if (count($words) >= 2) {
            $initials = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        } else {
            $initials = strtoupper(substr($user->name, 0, 2));
        }

        $isUsingDefaultPassword = $member ? Hash::check($member->nis, $user->password) : false;

        return view('profile.index', compact(
            'user',
            'member',
            'initials',
            'isUsingDefaultPassword'
        ));
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('profile.index')
            ->with('success', 'Password berhasil diperbarui.');
    }
}

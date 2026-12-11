<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $role = (string) $request->query('role', '');
        $status = (string) $request->query('status', '');
        $q = trim((string) $request->query('q', ''));

        $users = User::with('company')
            ->whereIn('role', [User::ROLE_SEEKER, User::ROLE_EMPLOYER])
            ->when(in_array($role, [User::ROLE_SEEKER, User::ROLE_EMPLOYER], true), fn ($query) => $query->where('role', $role))
            ->when($status === 'active', fn ($query) => $query->whereNull('suspended_at'))
            ->when($status === 'suspended', fn ($query) => $query->whereNotNull('suspended_at'))
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'role', 'status', 'q'));
    }

    public function show(User $user): View
    {
        $user->load(['company', 'seekerProfile'])->loadCount(['applications', 'experiences', 'educations']);

        return view('admin.users.show', compact('user'));
    }

    /** Nonaktifkan / aktifkan kembali akun. */
    public function toggleSuspend(Request $request, User $user): RedirectResponse
    {
        if ($user->isAdmin() || $user->is($request->user())) {
            return back()->with('error', 'Akun admin tidak bisa dinonaktifkan.');
        }

        $user->update(['suspended_at' => $user->isSuspended() ? null : now()]);

        return back()->with('success', $user->isSuspended()
            ? "Akun {$user->name} dinonaktifkan."
            : "Akun {$user->name} diaktifkan kembali.");
    }
}

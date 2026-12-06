<?php

namespace App\Http\Controllers;

use App\Http\Requests\ManageUserRequest;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function create(): View
    {
        return view('users.create');
    }

    public function store(ManageUserRequest $request): RedirectResponse
    {
        User::create($request->validated());

        return redirect()
            ->route('profile.edit')
            ->with('status', 'Akun pengguna baru berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('users.edit', compact('user'));
    }

    public function update(ManageUserRequest $request, User $user): RedirectResponse
    {
        $data = $request->safe()->only(['name', 'email', 'role', 'no_hp', 'alamat']);

        if ($request->filled('password')) {
            $data['password'] = $request->validated('password');
        }

        // Cegah admin menurunkan perannya sendiri jika ia satu-satunya admin
        if ($user->id === $request->user()->id && $data['role'] !== 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()
                ->withInput()
                ->with('error', 'Tidak dapat mengubah peran karena Anda satu-satunya admin.');
        }

        $user->update($data);

        return redirect()
            ->route('profile.edit')
            ->with('status', "Profil {$user->name} berhasil diperbarui.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return redirect()
                ->route('profile.edit')
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        try {
            $user->delete();
        } catch (QueryException) {
            return redirect()
                ->route('profile.edit')
                ->with('error', 'Akun tidak dapat dihapus karena sudah memiliki riwayat transaksi.');
        }

        return redirect()
            ->route('profile.edit')
            ->with('status', "Akun {$user->name} berhasil dihapus.");
    }
}

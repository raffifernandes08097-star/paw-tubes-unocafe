<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::with('branch')->latest()->get();

        return view('users.index', compact('users'));
    }

    public function create(): View
    {
        $branches = Branch::orderBy('name')->get();

        return view('users.create', compact('branches'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', Rule::in(['owner', 'staff'])],
        ], [
            'branch_id.required' => 'Cabang wajib dipilih.',
            'name.required' => 'Nama pengguna wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar pada akun lain.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'role.required' => 'Peran pengguna wajib dipilih.',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun pengguna baru berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        $branches = Branch::orderBy('name')->get();

        return view('users.edit', compact('user', 'branches'));
    }

    public function update(Request $request, User $user): RedirectResponse
{
    $validated = $request->validate([
        'branch_id' => ['required', 'exists:branches,id'],
        'name' => ['required', 'string', 'max:100'],
        'email' => [
            'required',
            'email',
            'max:150',
            Rule::unique('users', 'email')->ignore($user->id),
        ],
        'password' => ['nullable', 'string', 'min:6'],
        'role' => ['required', Rule::in(['owner', 'staff'])],
    ], [
        'branch_id.required' => 'Cabang wajib dipilih.',
        'name.required' => 'Nama pengguna wajib diisi.',
        'email.required' => 'Email wajib diisi.',
        'email.unique' => 'Email sudah digunakan oleh akun lain.',
        'password.min' => 'Kata sandi baru minimal 6 karakter.',
        'role.required' => 'Peran pengguna wajib dipilih.',
    ]);

    // Cegah owner menurunkan perannya sendiri
    if ($user->id === auth()->id() && $validated['role'] !== 'owner') {
        return back()->with('error', 'Anda tidak dapat menurunkan peran akun sendiri.');
    }

    if (! empty($validated['password'])) {
        $validated['password'] = Hash::make($validated['password']);
    } else {
        unset($validated['password']);
    }

    $user->update($validated);

    return redirect()
        ->route('users.index')
        ->with('success', 'Data pengguna berhasil diperbarui.');
}

    public function destroy(User $user): RedirectResponse
    {
        if (auth()->id() === $user->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan login.');
    }

        if (\App\Models\Transaction::where('user_id', $user->id)->exists()
            || \App\Models\Expense::where('user_id', $user->id)->exists()) {
            return back()->with('error', 'Akun "' . $user->name . '" tidak bisa dihapus karena punya riwayat transaksi atau pengeluaran.');
    }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun pengguna berhasil dihapus.');
    }

    public function apiIndex(): JsonResponse
    {
        $users = User::with('branch:id,name')->latest()->get();

        return response()->json([
            'status' => 'success',
            'total' => $users->count(),
            'data' => $users,
        ], 200);
    }

    public function apiShow($id): JsonResponse
    {
        $user = User::with('branch:id,name')->find($id);

        if (! $user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data pengguna tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $user,
        ], 200);
    }
}
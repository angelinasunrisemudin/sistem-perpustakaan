<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Throwable;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('members.index', [
            'title' => 'Anggota',
            'members' => Member::with('user')->latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('members.create', [
            'title' => 'Tambah Anggota',
            'statuses' => Member::STATUSES,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->validateMember($request);
        $uploadedAvatar = null;

        try {
            if ($request->hasFile('avatar')) {
                $uploadedAvatar = $request->file('avatar')->store('avatars', 'public');
            }

            DB::transaction(function () use ($validated, $uploadedAvatar): void {
                $user = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => $validated['password'],
                    'role' => 'Anggota',
                    'avatar' => $uploadedAvatar,
                ]);

                Member::create([
                    'user_id' => $user->id,
                    'member_code' => Member::generateMemberCode(),
                    'identity_number' => $validated['identity_number'] ?? null,
                    'phone' => $validated['phone'] ?? null,
                    'address' => $validated['address'] ?? null,
                    'join_date' => $validated['join_date'],
                    'expired_date' => $validated['expired_date'] ?? null,
                    'status' => $validated['status'],
                    'max_borrow_quota' => $validated['max_borrow_quota'],
                ]);
            });

            return redirect()->route('members.index')->with('success', 'Anggota berhasil ditambahkan.');
        } catch (Throwable $e) {
            report($e);

            if (is_string($uploadedAvatar)) {
                Storage::disk('public')->delete($uploadedAvatar);
            }

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan anggota. Silakan coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Member $member)
    {
        $member->load('user');

        return view('members.show', [
            'member' => $member,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Member $member)
    {
        $member->load('user');

        return view('members.edit', [
            'title' => 'Ubah Anggota',
            'member' => $member,
            'statuses' => Member::STATUSES,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Member $member)
    {
        $member->load('user');
        $validated = $this->validateMember($request, $member);
        $uploadedAvatar = null;

        try {
            $oldAvatar = $member->user?->avatar;

            if ($request->hasFile('avatar')) {
                $uploadedAvatar = $request->file('avatar')->store('avatars', 'public');
            }

            DB::transaction(function () use ($member, $validated, $uploadedAvatar): void {
                $userData = [
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                ];

                if (! empty($validated['password'])) {
                    $userData['password'] = $validated['password'];
                }

                if ($uploadedAvatar !== null) {
                    $userData['avatar'] = $uploadedAvatar;
                }

                $member->user->update($userData);

                $member->update([
                    'identity_number' => $validated['identity_number'] ?? null,
                    'phone' => $validated['phone'] ?? null,
                    'address' => $validated['address'] ?? null,
                    'join_date' => $validated['join_date'],
                    'expired_date' => $validated['expired_date'] ?? null,
                    'status' => $validated['status'],
                    'max_borrow_quota' => $validated['max_borrow_quota'],
                ]);
            });

            if ($uploadedAvatar !== null && $oldAvatar) {
                Storage::disk('public')->delete($oldAvatar);
            }

            return redirect()->route('members.index')->with('success', 'Anggota berhasil diperbarui.');
        } catch (Throwable $e) {
            report($e);

            if (is_string($uploadedAvatar)) {
                Storage::disk('public')->delete($uploadedAvatar);
            }

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui anggota. Silakan coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Member $member)
    {
        try {
            if (
                Schema::hasTable('borrowings')
                && DB::table('borrowings')
                    ->where('member_id', $member->id)
                    ->whereIn('status', ['borrowed', 'overdue'])
                    ->exists()
            ) {
                return back()->with('error', 'Anggota tidak dapat dihapus karena masih memiliki pinjaman aktif.');
            }

            if (
                Schema::hasTable('fines')
                && DB::table('fines')
                    ->where('member_id', $member->id)
                    ->where('status', 'unpaid')
                    ->exists()
            ) {
                return back()->with('error', 'Anggota tidak dapat dihapus karena masih memiliki denda yang belum dibayar.');
            }

            $member->load('user');
            $avatar = $member->user?->avatar;

            DB::transaction(function () use ($member): void {
                if ($member->user) {
                    $member->user->delete();
                } else {
                    $member->delete();
                }
            });

            if ($avatar) {
                Storage::disk('public')->delete($avatar);
            }

            return redirect()->route('members.index')->with('success', 'Anggota berhasil dihapus.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Terjadi kesalahan saat menghapus anggota. Silakan coba lagi.');
        }
    }

    /**
     * Validate request data for storing or updating a member.
     *
     * @return array<string, mixed>
     */
    private function validateMember(Request $request, ?Member $member = null): array
    {
        $isUpdate = $member !== null;

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                $isUpdate
                    ? Rule::unique('users', 'email')->ignore($member->user_id)
                    : Rule::unique('users', 'email'),
            ],
            'password' => [
                $isUpdate ? 'nullable' : 'required',
                'string',
                'min:6',
                'confirmed',
            ],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
            'identity_number' => [
                'nullable',
                'string',
                'max:50',
                $isUpdate
                    ? Rule::unique('members', 'identity_number')->ignore($member->id)
                    : Rule::unique('members', 'identity_number'),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'join_date' => ['required', 'date'],
            'expired_date' => ['nullable', 'date', 'after_or_equal:join_date'],
            'status' => ['required', Rule::in(array_keys(Member::STATUSES))],
            'max_borrow_quota' => ['required', 'integer', 'min:1', 'max:255'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.string' => 'Nama lengkap harus berupa teks.',
            'name.max' => 'Nama lengkap maksimal 255 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.string' => 'Kata sandi harus berupa teks.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'avatar.image' => 'Avatar harus berupa file gambar.',
            'avatar.mimes' => 'Format avatar harus JPG, JPEG, PNG, atau WEBP.',
            'avatar.max' => 'Ukuran avatar maksimal 1MB.',
            'identity_number.string' => 'Nomor identitas harus berupa teks.',
            'identity_number.max' => 'Nomor identitas maksimal 50 karakter.',
            'identity_number.unique' => 'Nomor identitas sudah terdaftar.',
            'phone.string' => 'Nomor telepon harus berupa teks.',
            'phone.max' => 'Nomor telepon maksimal 20 karakter.',
            'address.string' => 'Alamat harus berupa teks.',
            'join_date.required' => 'Tanggal bergabung wajib diisi.',
            'join_date.date' => 'Format tanggal bergabung tidak valid.',
            'expired_date.date' => 'Format tanggal kedaluwarsa tidak valid.',
            'expired_date.after_or_equal' => 'Tanggal kedaluwarsa tidak boleh sebelum tanggal bergabung.',
            'status.required' => 'Status keanggotaan wajib dipilih.',
            'status.in' => 'Status keanggotaan tidak valid.',
            'max_borrow_quota.required' => 'Kuota pinjam maksimal wajib diisi.',
            'max_borrow_quota.integer' => 'Kuota pinjam maksimal harus berupa angka.',
            'max_borrow_quota.min' => 'Kuota pinjam maksimal minimal 1 buku.',
            'max_borrow_quota.max' => 'Kuota pinjam maksimal terlalu besar.',
        ]);
    }
}

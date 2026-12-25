<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookCopy;
use App\Models\BookReservation;
use App\Models\Borrowing;
use App\Models\Fine;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Throwable;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $timezone = 'Asia/Makassar';
        $today = today($timezone);

        $data = [
            'title' => 'Dashboard',
            'totalUsers' => User::count(),
            'adminCount' => User::where('role', 'Admin')->count(),
            'anggotaCount' => User::where('role', 'Anggota')->count(),
        ];

        if ($user->role === 'Admin') {
            $monthlyLabels = [];
            $monthlyCounts = [];

            for ($i = 5; $i >= 0; $i--) {
                $month = Carbon::now($timezone)->subMonths($i);
                $monthlyLabels[] = $month->translatedFormat('M Y');
                $monthlyCounts[] = Borrowing::query()
                    ->whereBetween('borrowed_at', [
                        $month->copy()->startOfMonth(),
                        $month->copy()->endOfMonth(),
                    ])
                    ->count();
            }

            $data['adminStats'] = [
                'total_books' => Book::count(),
                'available_copies' => BookCopy::where('status', 'available')->count(),
                'borrowed_copies' => BookCopy::where('status', 'borrowed')->count(),
                'active_borrowings' => Borrowing::whereIn('status', ['borrowed', 'overdue'])->count(),
                'due_or_overdue_today' => Borrowing::whereIn('status', ['borrowed', 'overdue'])
                    ->whereDate('due_date', '<=', $today)
                    ->count(),
                'unpaid_fines_total' => Fine::where('status', 'unpaid')->sum('amount'),
                'pending_reservations' => BookReservation::where('status', 'pending')->count(),
            ];
            $data['monthlyLabels'] = $monthlyLabels;
            $data['monthlyCounts'] = $monthlyCounts;
        } else {
            $member = $user->member;

            $activeBorrowingsCount = 0;
            $nearestDueDate = null;
            $unpaidFinesTotal = 0;
            $activeReservationsCount = 0;
            $readyReservationsCount = 0;

            if ($member) {
                $activeBorrowingsCount = Borrowing::where('member_id', $member->id)
                    ->whereIn('status', ['borrowed', 'overdue'])
                    ->count();

                $nearestDueDate = Borrowing::where('member_id', $member->id)
                    ->whereIn('status', ['borrowed', 'overdue'])
                    ->orderBy('due_date')
                    ->value('due_date');

                $unpaidFinesTotal = Fine::where('member_id', $member->id)
                    ->where('status', 'unpaid')
                    ->sum('amount');

                $activeReservationsCount = BookReservation::where('member_id', $member->id)
                    ->whereIn('status', ['pending', 'ready'])
                    ->count();

                $readyReservationsCount = BookReservation::where('member_id', $member->id)
                    ->where('status', 'ready')
                    ->count();
            }

            $recommendedBooks = Book::query()
                ->with(['author', 'category'])
                ->withCopyCounts()
                ->withCount('borrowings')
                ->withAvg('visibleReviews as average_rating', 'rating')
                ->orderByDesc('average_rating')
                ->orderByDesc('borrowings_count')
                ->limit(4)
                ->get();

            $data['memberStats'] = [
                'has_member' => (bool) $member,
                'active_borrowings' => $activeBorrowingsCount,
                'nearest_due_date' => $nearestDueDate ? Carbon::parse($nearestDueDate) : null,
                'unpaid_fines_total' => $unpaidFinesTotal,
                'active_reservations' => $activeReservationsCount,
                'ready_reservations' => $readyReservationsCount,
            ];
            $data['recommendedBooks'] = $recommendedBooks;
        }

        return view('dashboard.index', $data);
    }

    public function show()
    {
        return view('dashboard.show', [
            'title' => 'My Profile',
            'user' => auth()->user(),
        ]);
    }

    public function edit()
    {
        return view('dashboard.edit', [
            'title' => 'Change User',
            'user' => auth()->user(),
        ]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $isSensitiveChange = $request->filled('password')
            || strtolower((string) $request->input('email')) !== strtolower((string) $user->email);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'current_password' => [
                Rule::requiredIf($isSensitiveChange),
                'nullable',
                'string',
                'current_password',
            ],
            'password' => ['nullable', 'string', Password::min(8)->letters()->numbers(), 'confirmed'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.string' => 'Nama lengkap harus berupa teks.',
            'name.max' => 'Nama lengkap maksimal 255 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'email.unique' => 'Email sudah terdaftar.',
            'current_password.required' => 'Kata sandi saat ini wajib diisi untuk mengubah email atau kata sandi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.string' => 'Kata sandi baru harus berupa teks.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.letters' => 'Kata sandi baru harus mengandung huruf.',
            'password.numbers' => 'Kata sandi baru harus mengandung angka.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'avatar.image' => 'Avatar harus berupa file gambar.',
            'avatar.mimes' => 'Format avatar harus JPG, JPEG, PNG, atau WEBP.',
            'avatar.max' => 'Ukuran avatar maksimal 1MB.',
        ]);

        try {
            unset($validated['current_password']);

            $newPassword = $validated['password'] ?? null;

            if (empty($newPassword)) {
                unset($validated['password']);
            }

            $oldAvatar = $user->avatar;

            if ($request->hasFile('avatar')) {
                $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
            }

            $user->update($validated);

            if (! empty($newPassword)) {
                Auth::logoutOtherDevices($newPassword);
                $request->session()->regenerate();
            }

            if ($request->hasFile('avatar') && $oldAvatar) {
                Storage::disk('public')->delete($oldAvatar);
            }

            return redirect()->route('dashboard.show')->with('success', 'Profil berhasil diperbarui.');
        } catch (Throwable $e) {
            report($e);

            if (is_string($validated['avatar'] ?? null)) {
                Storage::disk('public')->delete($validated['avatar']);
            }

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui profil. Silakan coba lagi.');
        }
    }
}

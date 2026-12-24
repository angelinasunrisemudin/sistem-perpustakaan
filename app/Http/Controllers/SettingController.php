<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Throwable;

class SettingController extends Controller
{
    public function index()
    {
        return view('setting.index', [
            'title' => 'Setting',
            'setting' => Setting::first(),
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'app_name' => ['required', 'string', 'max:255'],
            'copyright' => ['required', 'string', 'max:255'],
            'keywords' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
        ], [
            'app_name.required' => 'Nama aplikasi wajib diisi.',
            'app_name.string' => 'Nama aplikasi harus berupa teks.',
            'app_name.max' => 'Nama aplikasi maksimal 255 karakter.',
            'copyright.required' => 'Copyright wajib diisi.',
            'copyright.string' => 'Copyright harus berupa teks.',
            'copyright.max' => 'Copyright maksimal 255 karakter.',
            'keywords.string' => 'Keywords harus berupa teks.',
            'keywords.max' => 'Keywords maksimal 255 karakter.',
            'description.string' => 'Deskripsi harus berupa teks.',
            'logo.image' => 'Logo harus berupa file gambar.',
            'logo.mimes' => 'Format logo harus JPG, JPEG, PNG, atau WEBP.',
            'logo.max' => 'Ukuran logo maksimal 1MB.',
        ]);

        try {
            $setting = Setting::first();
            $oldLogo = $setting?->logo;

            if ($request->hasFile('logo')) {
                $validated['logo'] = $request->file('logo')->store('logos', 'public');
            }

            if ($setting) {
                $setting->update($validated);
            } else {
                Setting::create($validated);
            }

            if ($request->hasFile('logo') && $oldLogo) {
                Storage::disk('public')->delete($oldLogo);
            }

            return redirect()->route('setting.index')->with('success', 'Pengaturan berhasil diperbarui.');
        } catch (Throwable $e) {
            report($e);

            if (is_string($validated['logo'] ?? null)) {
                Storage::disk('public')->delete($validated['logo']);
            }

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan pengaturan. Silakan coba lagi.');
        }
    }
}

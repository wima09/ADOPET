<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PaymentSettingController extends Controller
{
    // Halaman pengaturan barcode
    public function index()
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $setting = PaymentSetting::firstOrCreate(
            ['id' => 1],
            [
                'payment_label' => 'DANA',
                'is_active' => true,
            ]
        );

        return view('admin.payment-settings.index', compact('setting'));
    }

    // Simpan atau ganti barcode
    public function update(Request $request)
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $validated = $request->validate([
            'payment_label' => ['required', 'string', 'max:50'],
            'qr_code' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $setting = PaymentSetting::firstOrCreate(
            ['id' => 1],
            ['payment_label' => 'DANA', 'is_active' => true]
        );

        if ($request->hasFile('qr_code')) {
            $oldPath = $setting->qr_code_path;

            $newPath = $request->file('qr_code')->store(
                'payment-settings',
                'public'
            );

            $setting->qr_code_path = $newPath;

            if ($oldPath) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        $setting->payment_label = $validated['payment_label'];
        $setting->is_active = $request->boolean('is_active');
        $setting->save();

        return back()->with('success', 'Pengaturan pembayaran berhasil diperbarui.');
    }

    // Hapus barcode
    public function destroy()
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $setting = PaymentSetting::find(1);

        if ($setting && $setting->qr_code_path) {
            Storage::disk('public')->delete($setting->qr_code_path);

            $setting->update([
                'qr_code_path' => null,
            ]);
        }

        return back()->with('success', 'Barcode pembayaran berhasil dihapus.');
    }
}

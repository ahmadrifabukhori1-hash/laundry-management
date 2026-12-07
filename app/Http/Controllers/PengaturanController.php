<?php

namespace App\Http\Controllers;

use App\Models\PengaturanLaundry;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PengaturanController extends Controller
{
    public function index()
    {
        return view('pengaturan.index', [
            'pengaturan' => PengaturanLaundry::current(),
            'karyawan' => User::orderBy('shift')->get(),
        ]);
    }

    public function updateProfil(Request $request)
    {
        $pengaturan = PengaturanLaundry::current();

        $data = $request->validate([
            'nama_laundry' => ['required', 'string', 'max:100'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'no_telp' => ['nullable', 'string', 'max:30'],
            'jam_operasional' => ['required', 'string', 'max:100'],
            'catatan_nota' => ['required', 'string', 'max:1000'],
            'pin_otorisasi' => ['required', 'string'],
        ]);

        $this->ensureValidPin($pengaturan, $data['pin_otorisasi']);

        $pengaturan->update([
            'nama_laundry' => $data['nama_laundry'],
            'alamat' => $data['alamat'],
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'no_telp' => $data['no_telp'],
            'jam_operasional' => $data['jam_operasional'],
            'catatan_nota' => $data['catatan_nota'],
        ]);

        return back()->with('success', 'Profil laundry dan klausul nota berhasil diperbarui.');
    }

    public function updateKaryawan(Request $request, User $user)
    {
        $pengaturan = PengaturanLaundry::current();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:6'],
            'pin_otorisasi' => ['required', 'string'],
        ]);

        $this->ensureValidPin($pengaturan, $data['pin_otorisasi']);

        $update = [
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
        ];

        if (! empty($data['password'])) {
            $update['password'] = Hash::make($data['password']);
        }

        $user->update($update);

        return back()->with('success', "Data akun {$user->shift} berhasil diperbarui. Riwayat transaksi lama tetap menampilkan nama karyawan sebelumnya.");
    }

    public function updatePin(Request $request)
    {
        $pengaturan = PengaturanLaundry::current();

        $data = $request->validate([
            'pin_lama' => ['required', 'string'],
            'pin_baru' => ['required', 'string', 'min:4', 'max:20', 'confirmed'],
        ]);

        $this->ensureValidPin($pengaturan, $data['pin_lama'], 'pin_lama');

        $pengaturan->update([
            'pin_otorisasi' => Hash::make($data['pin_baru']),
        ]);

        return back()->with('success', 'PIN otorisasi khusus berhasil diperbarui.');
    }

    private function ensureValidPin(PengaturanLaundry $pengaturan, string $pin, string $field = 'pin_otorisasi'): void
    {
        if (! $pengaturan->verifyPin($pin)) {
            throw ValidationException::withMessages([
                $field => 'PIN otorisasi khusus salah.',
            ]);
        }
    }
}

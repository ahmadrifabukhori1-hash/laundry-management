<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LayananController extends Controller
{
    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'nama_layanan' => ['required', 'string', 'max:100'],
            'kategori' => ['required', Rule::in(['kiloan', 'satuan'])],
            'kecepatan' => ['nullable', Rule::in(['reguler', 'ekspres'])],
            'estimasi_jam' => ['required', 'integer', 'min:1', 'max:720'],
            'harga' => ['required', 'integer', 'min:500'],
            'status_aktif' => ['nullable', 'boolean'],
        ]);

        if ($data['kategori'] === 'satuan') {
            $data['kecepatan'] = null;
        } elseif (empty($data['kecepatan'])) {
            $data['kecepatan'] = 'reguler';
        }

        $data['status_aktif'] = $request->boolean('status_aktif', true);

        return $data;
    }

    public function index()
    {
        $data = Layanan::orderBy('kategori')->orderBy('kecepatan')->orderBy('nama_layanan')->get();

        return view('layanan.index', compact('data'));
    }

    public function create()
    {
        return view('layanan.create');
    }

    public function store(Request $request)
    {
        Layanan::create($this->validatedData($request));

        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Layanan $layanan)
    {
        return view('layanan.edit', compact('layanan'));
    }

    public function update(Request $request, Layanan $layanan)
    {
        $layanan->update($this->validatedData($request));

        return redirect()->route('layanan.index')->with('success', 'Layanan diperbarui. Data transaksi lama tetap menggunakan harga saat transaksi dibuat.');
    }

    public function destroy(Layanan $layanan)
    {
        $layanan->delete();

        return back()->with('success', 'Layanan dihapus. Riwayat transaksi lama tetap aman.');
    }
}

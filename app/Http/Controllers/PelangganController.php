<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    private function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ];
    }

    public function index(Request $request)
    {
        $q = $request->query('q');

        $data = Pelanggan::when($q, function ($query, $q) {
            $query->where('nama', 'like', "%{$q}%")
                ->orWhere('no_hp', 'like', "%{$q}%");
        })->latest()->paginate(10)->withQueryString();

        return view('pelanggan.index', compact('data', 'q'));
    }

    public function create()
    {
        return view('pelanggan.create');
    }

    public function store(Request $request)
    {
        $pelanggan = Pelanggan::create($request->validate($this->rules()));

        if ($request->input('return_to') === 'orders.create') {
            return redirect()
                ->route('orders.create', ['pelanggan_id' => $pelanggan->id])
                ->with('success', "Pelanggan {$pelanggan->nama} berhasil ditambahkan dan langsung dipilih.");
        }

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $pelanggan->update($request->validate($this->rules()));

        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        if ($pelanggan->orders()->exists()) {
            return back()->withErrors('Pelanggan tidak bisa dihapus karena sudah memiliki order.');
        }

        $pelanggan->delete();

        return back()->with('success', 'Pelanggan dihapus.');
    }
}

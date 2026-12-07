<?php

namespace App\Http\Controllers;

use App\Models\TarifJarak;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TarifJarakController extends Controller
{
    public function index()
    {
        $tarif = TarifJarak::orderBy('jarak_km')->get();

        return view('tarif_jarak.index', compact('tarif'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'jarak_km' => ['required', 'numeric', 'min:0.1', 'max:100', 'unique:tarif_jarak,jarak_km'],
            'biaya' => ['required', 'integer', 'min:0'],
            'keterangan' => ['nullable', 'string', 'max:150'],
        ]);

        TarifJarak::create($data);

        return back()->with('success', 'Tarif jarak berhasil ditambahkan.');
    }

    public function update(Request $request, TarifJarak $tarifJarak)
    {
        $data = $request->validate([
            'jarak_km' => ['required', 'numeric', 'min:0.1', 'max:100', Rule::unique('tarif_jarak', 'jarak_km')->ignore($tarifJarak->id)],
            'biaya' => ['required', 'integer', 'min:0'],
            'keterangan' => ['nullable', 'string', 'max:150'],
        ]);

        $tarifJarak->update($data);

        return back()->with('success', 'Tarif jarak diperbarui.');
    }

    public function destroy(TarifJarak $tarifJarak)
    {
        $tarifJarak->delete();

        return back()->with('success', 'Tarif jarak dihapus.');
    }
}

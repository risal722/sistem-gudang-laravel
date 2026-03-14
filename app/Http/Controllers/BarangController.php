<?php

namespace App\Http\Controllers;

use App\Models\LogBarangKeluar;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::all();
        return view('Barang.index', ['barangs' => $barangs]);
    }

    public function create()
    {
        return view('Barang.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sku'   => 'required|string|max:50',
            'nama'  => 'required|string|max:100',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
        ]);

        $barang = Barang::create($validated);

        if ($barang) {
            return redirect()->route('barang.index')
                ->with('success', 'Barang berhasil ditambahkan.');
        }

        return redirect()->back()
            ->with('error', 'Gagal menambahkan barang.');
    }

    public function edit(string $id)
    {
        $barang = Barang::findOrFail($id);
        return view('Barang.edit', ['barang' => $barang]);
    }

    public function update(Request $request, string $id)
    {
        $barang = Barang::findOrFail($id);

        $validated = $request->validate([
            'sku'   => 'required|string|max:50|unique:barangs,sku,' . $barang->id,
            'nama'  => 'required|string|max:255',
            'price' => 'required',
            'stock' => 'required|integer|min:0',
        ]);

        $validated['price'] = str_replace('.', '', $validated['price']);

        $barang->update($validated);

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil diubah.');
    }

    public function destroy(string $id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil dihapus.');
    }

    public function barangKeluarView()
    {
        $barangs = Barang::all(); // ambil semua barang
        return view('Barang.keluar', compact('barangs'));
    }

    public function barangKeluarPost(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah_keluar' => 'required|integer|min:1'
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        if ($barang->stock < $request->jumlah_keluar) {
            return redirect()->back()->with('error', 'Stock tidak mencukupi!');
        }

        // Kurangi stok
        $barang->stock -= $request->jumlah_keluar;
        $barang->save();

        // Simpan log keluar
        LogBarangKeluar::create([
            'barang_id' => $barang->id,
            'jumlah' => $request->jumlah_keluar
        ]);

        return redirect()->route('dashboard')->with('success', 'Barang keluar berhasil diproses.');
    }
}

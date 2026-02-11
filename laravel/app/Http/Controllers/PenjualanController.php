<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Pelanggan;
use App\Models\Penjualan;


class PenjualanController extends Controller
{
    //
        public function index()
    {
        $penjualan = Penjualan::with('pelanggan')->paginate(5);
    return view('penjualan.index', compact('penjualan'));
    }

    public function create(){
    $pelanggan = Pelanggan::all();
    return view('penjualan.create', compact('pelanggan'));
   }

    public function store(Request $request){
    $request->validate([
        'pelanggan_id' => 'required|exists:pelanggan,id',
        'tanggal_penjualan' => 'required|date',
    ]);

    Penjualan::create([
        'pelanggan_id' => $request->pelanggan_id,
        'tanggal_penjualan' => $request->tanggal_penjualan,
    ]);

    return redirect()->route('penjualan.index')
        ->with('success', 'Penjualan Berhasil Ditambahkan');
}

    public function edit($id){
    $penjualan = Penjualan::findOrFail($id);
    $pelanggan = Pelanggan::all();
    return view('penjualan.edit', compact('penjualan', 'pelanggan'));
   }

   public function update(Request $request, $id)
{
    $request->validate([
        'pelanggan_id' => 'required|exists:pelanggan,id',
        'tanggal_penjualan' => 'required|date',
    ]);

    $penjualan = Penjualan::findOrFail($id);
    $penjualan->update([
        'pelanggan_id' => $request->pelanggan_id,
        'tanggal_penjualan' => $request->tanggal_penjualan,
    ]);

    return redirect()->route('penjualan.index')
        ->with('success', 'Penjualan Berhasil Diupdate');
}

   public function destroy($id){
    $penjualan = Penjualan::findOrFail($id);
    $penjualan->delete();
    return redirect()->route('penjualan.index')
    ->with('success', 'Penjualan Berhasil Dihapus');
   }

}

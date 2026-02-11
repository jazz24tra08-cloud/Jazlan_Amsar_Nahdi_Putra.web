<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;

class PelangganController extends Controller
{
    //
        public function index(){
    $pelanggan = Pelanggan::simplePaginate(5);
    return view('pelanggan.index', compact('pelanggan'));
   }

   public function create(){
    return view('pelanggan.create');
   }

   public function store(Request $request){
    $request->validate([
        'nama_pelanggan' => 'required|string|nullable',
        'alamat' => 'required|string|nullable',
    ]);

    Pelanggan::create([
        'nama_pelanggan' => $request->nama_pelanggan,
        'alamat' => $request->alamat,
    ]);

    return redirect()->route('pelanggan.index')
    ->with('success', 'Pelanggan Berhasil Ditambahkan');
   }


   public function edit($id){
    $pelanggan = Pelanggan::findOrFail($id);
    return view('pelanggan.edit', compact('pelanggan'));
   }

   public function update(Request $request, $id){
     $request->validate([
        'nama_pelanggan' => 'required|string|nullable',
        'alamat' => 'required|string|nullable',
    ]);

        $pelanggan = Pelanggan::findOrFail($id);
    $pelanggan->update([
        'nama_pelanggan' => $request->nama_pelanggan,
        'alamat' => $request->alamat,
    ]);

    return redirect()->route('pelanggan.index')
    ->with('success', 'Pelanggan Berhasil Diupdate');
   }

   public function destroy($id){
    $pelanggan = Pelanggan::findOrFail($id);
    $pelanggan->delete();
    return redirect()->route('pelanggan.index')
    ->with('success', 'Pelanggan Berhasil Dihapus');
   }
}

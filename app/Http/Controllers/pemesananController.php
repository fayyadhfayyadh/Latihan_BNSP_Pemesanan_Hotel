<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemesanan;

class PemesananController extends Controller
{
    // Tampilkan semua data
    public function index()
    {
        $pemesanans = Pemesanan::all();
        return view('pemesanan.index', compact('pemesanans'));
    }

    // Tampilkan form tambah data
    public function create()
    {
        return view('pemesanan.create');
    }

    // Simpan data baru
    public function store(Request $request)
    {
            $request->validate([
            'nama_pemesanan'    => 'required|string|max:100',
            'nomor_identitas'   => 'required|digits:16', 
            'jenis_kelamin'     => 'required|string',
            'tipe_kamar'        => 'required|string',
            'harga'             => 'required|numeric',
            'tanggal_pemesanan' => 'required|date',
            'durasi_penginapan' => 'required|integer',
            'termasuk_breakfast'=> 'nullable|boolean',
            'total_biaya'       => 'required|numeric'
        ]);


        // pastikan checkbox breakfast default 0 kalau tidak dicentang
        $data = $request->all();
        $data['termasuk_breakfast'] = $request->has('termasuk_breakfast') ? 1 : 0;

        Pemesanan::create($data);

        return redirect('/')
            ->with('success', 'Data berhasil ditambahkan!');
    }

    public function show($id)
{
    $pemesanan = Pemesanan::findOrFail($id);
    return view('pemesanan.show', compact('pemesanan'));
}

}

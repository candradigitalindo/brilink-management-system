<?php

namespace App\Http\Controllers;

use App\Models\Loket;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class PelangganController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $pelanggans = Pelanggan::orderBy('created_at', 'DESC')->paginate(20);
        $title = 'Delete Pelanggan!';
        $text = "Apakah yakin hapus data Pelanggan ?";
        confirmDelete($title, $text);
        return view('pages.pelanggan.index', compact('pelanggans'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $lokets = Loket::orderBy('kode_loket', 'ASC')->get();
        return view('pages.pelanggan.create', compact('lokets'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'loket' => 'required|string',
            'nama_pelanggan'    => 'required|string',
            'nik'   => 'nullable|string',
            'no_hp' => 'required|string',
            'alamat'=> 'nullable|string',
            'kota'  => 'required|string'
        ]);

        $loket = Loket::where('kode_loket', $request->loket)->first();
        $count = Pelanggan::where('kode_loket', $loket->kode_loket)->count();
        $pelaggan = Pelanggan::create([
            'kode_loket'    => $loket->kode_loket,
            'kode_pelanggan'=> $count == 0 ? $loket->kode_loket."1" : $loket->kode_loket.$count+1,
            'nama_pelanggan'=> strtoupper($request->nama_pelanggan),
            'nik'   => $request->nik,
            'no_hp' => $request->no_hp,
            'alamat'=> $request->alamat,
            'kota'  => $request->kota
        ]);

        Alert::success('Berhasil', 'Data Pelanggan baru berhasil ditambahkan!');
        return redirect()->route('pelanggan.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        $lokets = Loket::orderBy('kode_loket', 'ASC')->get();
        return view('pages.pelanggan.edit', compact('pelanggan', 'lokets'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'loket' => 'required|string',
            'nama_pelanggan'    => 'required|string',
            'nik'   => 'nullable|string',
            'no_hp' => 'required|string',
            'alamat'=> 'nullable|string',
            'kota'  => 'required|string'
        ]);

        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->update([
            'kode_loket'    => $request->loket,
            'nama_pelanggan'=> strtoupper($request->nama_pelanggan),
            'nik'   => $request->nik,
            'no_hp' => $request->no_hp,
            'alamat'=> $request->alamat,
            'kota'  => $request->kota
        ]);

        Alert::success('Berhasil', 'Data Pelanggan berhasil di ubah!');
        return redirect()->route('pelanggan.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->delete();
        Alert::info('Berhasil', 'Data Pelanggan dihapus!');
        return redirect()->route('pelanggan.index');
    }
}

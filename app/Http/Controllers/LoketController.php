<?php

namespace App\Http\Controllers;

use App\Models\Loket;
use App\Models\User;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;


class LoketController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $lokets = Loket::orderBy('kode_loket', 'ASC')->paginate(20);
        $title = 'Delete Loket!';
        $text = "Apakah yakin hapus data loket ?";
        confirmDelete($title, $text);
        return view('pages.loket.index', compact('lokets'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('pages.loket.create');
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
            'nama_loket'    => 'required|string',
            'alamat_loket'  => 'required|string',
            'kota'          => 'required|string',
            'nomor_rekening_loket'  => 'required|string',
            'bank_loket'    => 'required|string'
        ]);

        $count = Loket::count();
        $no = Loket::orderBy('created_at', 'DESC')->first();
        $loket = Loket::create([
            'kode_loket'    => $count == 0 ? 10001 : $no->kode_loket + 1,
            'nama_loket'    => strtoupper($request->nama_loket),
            'alamat_loket'  => $request->alamat_loket,
            'kota'          => strtoupper($request->kota),
            'nomor_rekening_loket'  => $request->nomor_rekening_loket,
            'bank_loket'    => strtoupper($request->bank_loket)
        ]);

        Alert::success('Berhasil', 'Data Loket baru berhasil ditambahkan!');
        return redirect()->route('loket.index');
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
        $loket = Loket::findOrFail($id);
        return view('pages.loket.edit', compact('loket'));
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
            'nama_loket'    => 'required|string',
            'alamat_loket'  => 'required|string',
            'kota'          => 'required|string',
            'nomor_rekening_loket'  => 'required|string',
            'bank_loket'    => 'required|string'
        ]);

        $loket = Loket::findOrFail($id);
        $loket->update([
            'nama_loket'    => strtoupper($request->nama_loket),
            'alamat_loket'  => $request->alamat_loket,
            'kota'          => strtoupper($request->kota),
            'nomor_rekening_loket'  => $request->nomor_rekening_loket,
            'bank_loket'    => strtoupper($request->bank_loket)
        ]);

        Alert::success('Berhasil', 'Data Loket berhasil di update!');
        return redirect()->route('loket.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $loket = Loket::findOrFail($id);
        $cek_admin = User::where('kode_loket', $loket->kode_loket)->first();
        if ($cek_admin) {
            $cek_admin->delete();
        }
        $loket->delete();
        Alert::info('Berhasil', 'Data Loket dihapus!');
        return redirect()->route('loket.index');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Loket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $admins = User::where('type', 2)->paginate(20);
        $title = 'Delete Admin!';
        $text = "Apakah yakin hapus data admin ?";
        confirmDelete($title, $text);
        return view('pages.admin.index', compact('admins'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $lokets = Loket::orderBy('kode_loket', 'ASC')->get();
        return view('pages.admin.create', compact('lokets'));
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
            'loket'     => 'required|integer',
            'name'      => 'required|string',
            'username'     => 'required|string'
        ]);

        $admin = User::create([
            'name'  => strtoupper($request->name),
            'username' => $request->username,
            'password'  => Hash::make('12345678'),
            'type'  => 2,
            'kode_loket'    => $request->loket
        ]);

        Alert::success('Berhasil', 'Password : 12345678');
        return redirect()->route('admin.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $admin = User::findOrFail($id);
        $admin->update(['password' => Hash::make('12345678')]);
        Alert::success('Reset Berhasil', 'Password : 12345678');
        return redirect()->route('admin.index');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $admin = User::findOrFail($id);
        $lokets = Loket::orderBy('kode_loket', 'ASC')->get();
        return view('pages.admin.edit', compact('admin', 'lokets'));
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
            'loket'     => 'required|integer',
            'name'      => 'required|string',
            'email'     => 'required|email|string'
        ]);

        $admin = User::findOrFail($id);
        $admin->update([
            'name'  => strtoupper($request->name),
            'email' => $request->email,
            'type'  => 2,
            'kode_loket'    => $request->loket
        ]);

        Alert::success('Berhasil', 'Data Admin berhasil di update!');
        return redirect()->route('admin.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $admin = User::findOrFail($id);
        $admin->delete();
        Alert::info('Berhasil', 'Data Admin dihapus!');
        return redirect()->route('admin.index');
    }
}

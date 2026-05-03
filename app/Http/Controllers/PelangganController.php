<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;
use App\Models\User;
use App\Models\Wifi;

class PelangganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pelanggan = Pelanggan::all();
        return view('home.pelanggan.index', compact('pelanggan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = User::all();
        $pelanggan = Pelanggan::all();
        return view('home.pelanggan.create', compact('user', 'pelanggan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_admin' => 'required',
            'nama' => 'required|max:45',
            'no_telpon' => 'required',
            'alamat' => 'required',
        ]);

        Pelanggan::create([
            'id_admin' => $request->id_admin,
            'nama' => $request->nama,
            'no_telpon' => $request->no_telpon,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('pelanggan.index')
        ->with('success', 'Pelanggan berhasil di simpan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::all();
        $pelanggan = Pelanggan::find($id);

        return view('home.pelanggan.edit', compact('pelanggan', 'user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'id_admin' => 'required',
            'nama' => 'required|max:45',
            'no_telpon' => 'required',
            'alamat' => 'required',
        ]);

        $pelanggan = Pelanggan::find($id);

        $pelanggan->update([
            'id_admin' => $request->id_admin,
            'nama' => $request->nama,
            'no_telpon' => $request->no_telpon,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('pelanggan.index')
        ->with('success', 'Pelanggan berhasil di simpan');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pelanggan = Pelanggan::find($id);
        $pelanggan->delete();

        return redirect()->route('pelanggan.index');
    }

    /**
     * CEK DATA WIFI PELANGGAN
     */
    public function cekWifi($id)
    {
        $wifi = Wifi::where('id_pelanggan', $id)->first();

        if ($wifi) {
            return redirect()->route('wifi.index', $id);
        } else {
            return redirect()->route('wifi.create', $id);
        }
    }
}
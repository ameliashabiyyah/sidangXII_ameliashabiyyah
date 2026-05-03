<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wifi;
use App\Models\M_b_p_s;
use App\Models\Pelanggan;

class WifiController extends Controller
{
    public function index($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        $wifi = Wifi::with(['m_b_p_s','pelanggan'])
            ->where('id_pelanggan', $id)
            ->get();

        return view('home.wifi.index', compact('wifi','pelanggan'));
    }

    public function create($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        $m_b_p_s = M_b_p_s::all();

        return view('home.wifi.create', compact('pelanggan','m_b_p_s'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pelanggan' => 'required',
            'nama_wifi' => 'required',
            'password' => 'required|max:20', // ✅ tambah max 20
            'id_m_b_p_s' => 'required',
        ]);

        Wifi::create([
            'id_pelanggan' => $request->id_pelanggan,
            'nama_wifi' => $request->nama_wifi,
            'password' => $request->password,
            'id_m_b_p_s' => $request->id_m_b_p_s,
            'waktu_tenggang' => 30 // ✅ tetap auto 30
        ]);

        return redirect()->route('wifi.index', $request->id_pelanggan);
    }

    public function edit($id)
    {
        $wifi = Wifi::findOrFail($id);

        $pelanggan = Pelanggan::all();
        $m_b_p_s = M_b_p_s::all();

        return view('home.wifi.edit', compact('wifi','pelanggan','m_b_p_s'));
    }

   public function update(Request $request, $id)
{
    $request->validate([
        'id_pelanggan' => 'required',
        'nama_wifi' => 'required',
        'password' => 'required|max:20',
        'id_m_b_p_s' => 'required',
    ]);

    $wifi = Wifi::findOrFail($id);

    // 🔥 simpan updated_at lama
    $oldUpdatedAt = $wifi->updated_at;

    $wifi->update([
        'id_pelanggan' => $request->id_pelanggan,
        'nama_wifi' => $request->nama_wifi,
        'password' => $request->password,
        'id_m_b_p_s' => $request->id_m_b_p_s,
    ]);

    // 🔥 balikin updated_at supaya tidak berubah
    $wifi->updated_at = $oldUpdatedAt;
    $wifi->save();

    return redirect()->route('wifi.index', $request->id_pelanggan);
}

    public function refresh($id)
{
    $wifi = Wifi::findOrFail($id);

    // hitung waktu yang sudah terpakai
    $selisih = $wifi->updated_at->diffInMinutes(now());
    $sisa = $wifi->waktu_tenggang - $selisih;

    if($sisa < 0){
        $sisa = 0;
    }

    // tambah 30 dari sisa
    $wifi->update([
        'waktu_tenggang' => $sisa + 30,
        'updated_at' => now()
    ]);

    return redirect()->route('wifi.index', $wifi->id_pelanggan);
}

    // 🔥 PAUSE
    public function nonaktif($id)
    {
        $wifi = Wifi::findOrFail($id);

        $selisih = floor($wifi->updated_at->diffInMinutes(now()));
        $sisa = (int) $wifi->waktu_tenggang - (int) $selisih;

        if($sisa < 0){
            $sisa = 0;
        }

        $wifi->waktu_tenggang = $sisa;

        // pause → waktu dibuat ke depan
        $wifi->updated_at = now()->addDays(1);

        $wifi->save();

        return redirect()->route('wifi.index', $wifi->id_pelanggan);
    }

    // 🔥 LANJUTKAN
    public function aktifkan($id)
    {
        $wifi = Wifi::findOrFail($id);

        $wifi->updated_at = now();
        $wifi->save();

        return redirect()->route('wifi.index', $wifi->id_pelanggan);
    }

    public function destroy($id)
    {
        $wifi = Wifi::findOrFail($id);
        $id_pelanggan = $wifi->id_pelanggan;

        $wifi->delete();

        return redirect()->route('wifi.index', $id_pelanggan);
    }
}
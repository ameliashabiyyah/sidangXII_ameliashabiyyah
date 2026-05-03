<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wifi;
use App\Models\M_b_p_s;
use App\Models\Pelanggan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // ✅ TOTAL DATA
        $totalMbps = M_b_p_s::count();
        $totalPelanggan = Pelanggan::count();
        $totalAdmin = User::count();

        // ✅ WIFI (HANYA YANG MASIH PUNYA PELANGGAN)
        $wifi = Wifi::with(['m_b_p_s','pelanggan'])
            ->whereHas('pelanggan') // 🔥 penting
            ->get();

        // ✅ KIRIM KE VIEW
        return view('home.dashboard', compact(
            'wifi',
            'totalMbps',
            'totalPelanggan',
            'totalAdmin'
        ));
    }
}
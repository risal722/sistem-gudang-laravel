<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\LogBarangKeluar;
use Carbon\Carbon;

class DashboardController extends Controller
{

    public function index()
    {


        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        $barangs = Barang::all();

        // Hitung jumlah barang keluar hari ini
        $barangKeluarToday = LogBarangKeluar::whereDate('created_at', Carbon::today())->sum('jumlah');

        // Ambil transaksi terakhir (barang terakhir ditambahkan atau diupdate)
        $lastTransaction = Barang::latest()->first();

        return view('dashboard', compact('barangs', 'barangKeluarToday', 'lastTransaction'));
    }

    public function __construct()
    {
        $this->middleware('auth');
    }
}

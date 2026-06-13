<?php

namespace App\Http\Controllers;

use App\Models\ItemPengeluaranBarang;
use App\Models\PengeluaranBarang;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $bulanIni = Carbon::now()->month;
        $tahunIni = Carbon::now()->year;

        $totalUsers = User::count();
        $totalProduct = Product::count();

        $totalOrder = PengeluaranBarang::whereMonth('created_at', $bulanIni)
            ->whereYear('created_at', $tahunIni)
            ->count();
        
        $totalPendapatan = PengeluaranBarang::whereMonth('created_at', $bulanIni)
            ->whereYear('created_at', $tahunIni)
            ->sum('total_harga');
        $totalPendapatan = "Rp. " . number_format($totalPendapatan);
        
        $latestOrder = PengeluaranBarang::latest()->take(5)->get()->map(function ($item) {
            $item->tanggal_transaksi = Carbon::parse($item->created_at)->locale('id')->translatedFormat('l,d-m-Y');
            return $item;
        });
        
        $produkTerlaris = ItemPengeluaranBarang::select('name_product')
            ->selectRaw('SUM(qty) as total_terjual')
            ->whereMonth('created_at', $bulanIni)
            ->whereYear('created_at', $tahunIni)
            ->groupBy('name_product')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        
        return view('dashboard.index', compact('totalUsers', 'totalProduct', 'totalOrder', 'totalPendapatan', 'latestOrder', 'produkTerlaris'));
    }
}

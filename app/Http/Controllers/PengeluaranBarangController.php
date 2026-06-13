<?php

namespace App\Http\Controllers;

use App\Models\ItemPengeluaranBarang;
use App\Models\PengeluaranBarang;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengeluaranBarangController extends Controller
{

    public function index ()
    {
        return view('pengeluaran-barang.index');
    }
    
    public function store (Request $request)
    {
        
        if(empty($request->product)) {
            toast()->error("nothing product select");
            return redirect()->back();
        }

        $request->validate([
            'product' => 'required|array|min:1',
            'bayar' => 'required|numeric|min:1',
        ], [
            'produk.required' => 'U need select product',
            'bayar.required' => 'U need fill this payment',
            'bayar.numeric' => 'Bayar harus berupa angka',
            'bayar.min' => 'Bayar minimal 1',
        ]);

        $product = collect($request->product);
        $bayar = $request->bayar;
        $total = $product->sum('sub_total');
        $kembalian = intval($bayar) - intval($total);

        if ($bayar < $total) {
            toast()->error('didnt enough to pay');
            return redirect()->back()->withInput([
                'product'   => $product,
                'bayar'     => $bayar,
                'total'     => $total,
                'kembalian' =>  $kembalian,
            ]);
        }

        $data = PengeluaranBarang::create([
            'nomor_pengeluaran' => PengeluaranBarang::nomorPengeluaran(),
            'nama_petugas'      =>  Auth::user()->name, // i just make value is NULL
            'total_harga'       =>  $total,
            'bayar'             =>  $bayar,
            'kembalian'         =>  $kembalian,
        ]);

        foreach ($product as $item) {
            ItemPengeluaranBarang::create([
                'nomor_pengeluaran' => $data->nomor_pengeluaran,
                'name_product'      => $item['name_product'],
                'qty'               => $item['qty'],
                'harga'             => $item['harga_jual'],
                'sub_total'         => $item['sub_total'],
            ]);

            Product::where('id', $item['product_id'])->decrement('stock', $item['qty']);
        } 

        toast()->success('Transaksi Tersimpan');
        return redirect()->route('pengeluaran-barang.index');

    }

    public function laporan()
    {
        $data = PengeluaranBarang::orderBy('created_at', 'desc')->get()->map(function ($item) {
            $item->tanggal_transaksi = Carbon::parse($item->created_at)->locale('id')->translatedFormat('l,d F Y');
            return $item;
        });

        return view('pengeluaran-barang.laporan', compact('data'));
    }

    public function detailLaporan(String $nomorPengeluaran)
    {
        $data = PengeluaranBarang::with('items')->where('nomor_pengeluaran', $nomorPengeluaran)->first();
        $data->total_harga = $data->items->sum('sub_total');
        $data->tanggal_transaksi = Carbon::parse($data->created_at)->locale('id')->translatedFormat('l, d F Y'); // buat tanggal dulu agar dapat muncul di view deatail pengeluaran barang
        return view('pengeluaran-barang.detail', compact('data'));
    }
}

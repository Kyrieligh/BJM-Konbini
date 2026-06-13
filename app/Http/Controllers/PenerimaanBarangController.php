<?php

namespace App\Http\Controllers;

use App\Models\PenerimaanBarang;
use App\Models\ItemPenerimaanBarang;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;


class PenerimaanBarangController extends Controller
{
    public function index ()
    {
        return view('penerimaan-barang.index');
    }
    public function store(Request $request)
    {
        
        $request->validate([
            'distributor' => 'required',
            'number_fakture' => 'required',
            'product' => 'required',
        ], [
            'distributor.required'      =>  'U must  fill distributor',
            'number_fakture.required'   =>  'U must fill Fackture Number',
            'product.required'          =>  'product must fill'
        ]);

        $newData = PenerimaanBarang::create([
            'nomor_penerimaan'          =>  PenerimaanBarang::nomorPenerimaan(), //kesalahan penulisan function
            'distributor'               =>  $request->distributor,
            'number_fakture'            =>  $request->number_fakture,
            'petugas_penerima'          =>  Auth::user()->name,
        ]);

        $product = $request->product;
        foreach ($product as $item) {
            ItemPenerimaanBarang::create([
                'nomor_penerimaan'  => $newData->nomor_penerimaan, //kesalah seharusnya namatable bukan method atau Function
                'name_product'      => $item['name_product'],
                'qty'               => $item['qty'],
                'harga_beli'        => $item['harga_beli'],
                'sub_total'         => $item['sub_total'],
            ]);

            Product::where('id', $item['product_id'])->increment('stock', $item['qty']);
        }

        toast()->success('Data berhasil ditambahkan');
        return redirect()->route('penerimaan-barang.index');
    }

    public function laporan ()
    {
        $penerimaanBarang = PenerimaanBarang::orderBy('created_at', 'desc')->get()->map(function ($item) {
            $item->tanggal_penerimaan = Carbon::parse($item->created_at)->locale('id')->translatedFormat('l, d F Y');
            return $item;
        });
        return view('laporan.penerimaan-barang.laporan', compact('penerimaanBarang')); 
    }

    public function detaillaporan (String $nomorPenerimaan) //typo deataillaporal
    {
        $data = PenerimaanBarang::with('items')->where('nomor_penerimaan', $nomorPenerimaan)->first();
        $data->tanggal_penerimaan = Carbon::parse($data->created_at)->locale('id')->translatedFormat('l, d F Y');
        $data->total = $data->items->sum('sub_total');
        return view('laporan.penerimaan-barang.detail', compact('data'));
    }   
}

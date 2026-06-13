

@extends('layout.app')
@section('content_title', 'Dashboard')
@section('content')

<div class="row"> {{--perbaikan pada component untuk dashboard --}}
    <x-dashboard-card type="bg-info" icon="fas fa-users" label="Total Users" value="{{ $totalUsers }}" />
    <x-dashboard-card type="bg-warning" icon="fas fa-briefcase" label="Total Produk" value="{{ $totalProduct }}" />
    <x-dashboard-card type="bg-success" icon="fas fa-shopping-bag" label="Total Order" value="{{ $totalOrder }}" />
    <x-dashboard-card type="bg-teal" icon="fas fa-dollar-sign" label="Total Pendapatan" value="{{ $totalPendapatan }}" />
</div>

<div class="row mt-4">
    <div class="col-8">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Transaksi Terakhir</h4>
            </div>
            <div class="card-body">
                <table class="table table-sm table-bordered">
                    <thead>
                        <tr>
                            <th>Tanggal Transaksi</th>
                            <th>Nomor Transaksi</th>
                            <th>Jumlah Item</th>
                            <th>Total Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($latestOrder as $item)
                        <tr>
                            <td>{{ $item->tanggal_transaksi }}</td>
                            <td>{{ $item->nomor_pengeluaran }}</td>
                            <td>{{ $item->items->sum('qty') }} pcs</td>
                            <td>Rp. {{ number_format($item->total_harga) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                Menampilkan 5 Data Transaksi Terakhir
            </div>
        </div>
    </div>

    <div class="col-4">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Produk Terlaris</h4>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Jumlah Terjual</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($produkTerlaris as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->name_product }}</td>
                            <td>{{ number_format($item->total_terjual) }} pcs</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                Menampilkan 5 Produk Terlaris Bulan ini
            </div>
        </div>
    </div>
</div>
@endsection
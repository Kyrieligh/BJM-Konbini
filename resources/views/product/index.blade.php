@extends('layout.app')
@section('content_title', 'Data Products')
@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Data Products</h3>
                </div>
                
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <x-product.form-product />
                        </div>
                    </div>
                    <x-alert :errors="$errors" />
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="table2" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th style="width: 5%;">No</th>
                                    <th>SKU</th>
                                    <th>Product Name</th>
                                    <th>Sales Price</th>
                                    <th>Payment Price</th>
                                    <th>Stock</th>
                                    <th>Active</th>
                                    <th style="width: 15%;">Option</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($products as $index => $product)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $product->sku }}</td>
                                        <td>{{ $product->name_product }}</td>
                                        <td>Rp. {{ number_format($product->harga_jual) }}</td>
                                        <td>Rp. {{ number_format($product->harga_beli_pokok) }}</td>
                                        <td>{{ number_format($product->stock) }}</td>
                                        <td>
                                            <p class="badge {{ $product->is_active ? 'badge-success' : 'badge-danger' }}">
                                                {{ $product->is_active ? 'Active' : 'non Active' }}
                                            </p>
                                        </td>
                                        <td>
                                            <div class="d-flex align-item-center">
                                                <x-product.form-product :id="$product->id" />
                                                    <a href="{{ route('master-data.products.destroy', $product->id) }}" class="btn btn-danger mx-1"
                                                        data-confirm-delete="true">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div> 
                </div> 
            </div> 
        </div> 
    </div> 
</div> 
@endsection
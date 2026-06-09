<div>
    <button type="button" class="btn {{ $id ? 'btn-warning mx-1' : 'btn-primary mb-2' }}" data-toggle="modal" data-target="#formProduct{{ $id ?? '' }}">
        @if ($id)
        <i class="fas fa-edit"></i>
        @else
        New Product
        @endif
    </button>

    <div class="modal fade" id="formProduct{{ $id ?? '' }}" @if(!$id) data-backdrop="static" @endif>
        <form action="{{ route('master-data.products.store') }}" method="POST">
            @csrf
            <input type="hidden" name="id" value="{{ $id ?? '' }}">

            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ $id ? 'Form Edit Product' : 'Form New Product' }}</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    
                    <div class="modal-body my-1">
                        <div class="form-group my-1">
                            <label for="name_product{{ $id ?? '' }}">Name Product</label>
                            <input type="text" name="name_product" id="name_product{{ $id ?? '' }}" class="form-control" value="{{ old('name_product', $name_product ?? '') }}">
                        </div>

                        <div class="form-group my-1">
                            <label for="category_id{{ $id ?? '' }}">Product Category</label>
                            <select name="category_id" id="category_id{{ $id ?? '' }}" class="form-control">
                                <option value="">Select Category</option>
                                @foreach ($categories as $item)
                                    <option value="{{ $item->id }}" {{ (old('category_id', $category_id ?? '') == $item->id) ? 'selected' : '' }}>
                                        {{ $item->name_category }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group my-1">
                            <label for="sales_price{{ $id ?? '' }}">Sales Price</label>
                            <input type="number" name="sales_price" id="sales_price{{ $id ?? '' }}" class="form-control" value="{{ old('sales_price', $sales_price ?? '') }}">
                        </div>

                        <div class="form-group my-1">
                            <label for="payment_price{{ $id ?? '' }}">Payment Price</label>
                            <input type="number" name="payment_price" id="payment_price{{ $id ?? '' }}" class="form-control" value="{{ old('payment_price', $payment_price ?? '') }}">
                        </div>

                        <div class="form-group my-1">
                            <label for="stock{{ $id ?? '' }}">Stock</label>
                            <input type="number" name="stock" id="stock{{ $id ?? '' }}" class="form-control" value="{{ old('stock', $stock ?? '') }}">
                        </div>

                        <div class="form-group my-1">
                            <label for="stock_minimal{{ $id ?? '' }}">Minimal Stock</label>
                            <input type="number" name="stock_minimal" id="stock_minimal{{ $id ?? '' }}" class="form-control" value="{{ old('stock_minimal', $stock_minimal ?? '') }}">
                        </div>

                        <div class="form-group my-2">
                            <div class="custom-control custom-checkbox d-flex align-items-center">
                                <input type="checkbox" name="is_active" id="is_active{{ $id ?? '' }}" class="form-check-input" value="1" 
                                {{ old('is_active', $is_active ?? true) ? 'checked' : '' }}>
                                <label for="is_active{{ $id ?? '' }}" class="text-secondary ml-4 pt-1">Active Status</label>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </div>
                </div>
            </form>
    </div>
    </div>
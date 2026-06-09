@extends('layout.app')
@section('content_title', 'Penerimaan Barang')
@section('content')
<div class="card">
    <form action="{{ route('penerimaan-barang.store') }}" method="POST" id="form-penerimaan-barang">        
        @csrf
        <div id="data-hidden"></div>
            <div class="d-flex align-items-center justify-content-between p-3 border-botton">
        <h4 class="h5">Penerimaan Barang</h4>
        <div>
            <button type="submit" class="btn btn-primary">Save item receive</button>
        </div>
    </div>
    <div class="card-body">
        
        <div class="form-gorup my-1">
            <label for="">Distributor</label>
            <input type="text" name="distributor" id="distributor" class="form-control" value="{{ old('distributor') }}">
            @error('distributor')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="form-group my-1">
            <label for="">Number fakture</label>
            <input type="text" name="number_fakture" id="number_fakture" class="form-control" value="{{ old('number_fakture') }}">
            @error('number_fakture')
                <small class="text-danger">{{ $message }}</small>
            @enderror 
        </div>
            <div class="d-flex">
                <div class="w-100">
                    <label for="">Product</label>
                    <select name="select2" id="select2" class="form-control"></select>
                </div>
                <div>
                    <label for="">Stock Available</label>
                    <input type="number" id="current_stock" class="form-control mx-1" style="width: 100px" readonly>
                </div>
                <div>
                    <label for="">Qty</label>
                    <input type="number" id="qty" class="form-control mx-1" style="width: 100px" min="1">
                </div>
                <div style="padding-top: 32px;">
                    <button type="button" class="btn btn-dark" id="btn-add">Add</button>
                </div>
            </div>
    </div>
    </form>
</div>

</div>
<div class="card">
    <div class="card-body">
        <table class="table table-sm" id="table-product">
            <thead>
                <tr>
                    <th>Name Product</th>
                    <th>Qty</th>
                    <th>Option</th>
                </tr>
            </thead>
            <tbody> </tbody>
        </table>
    </div>
</div>

@endsection
@push('script')
    <script>
        $(document).ready(function () {
            let selectedProduct = {};
            $('#select2').select2({
                theme:'bootstrap',
                placeholder:'Search Product....',
                ajax:{
                    url:"{{ route('get-data.product') }}",
                    dataType: "json",
                    delay:250,
                    data:(params) => {
                        return{
                            search:params.term
                        }
                    },
                    processResults:(data)=>{
                        data.forEach(item => {
                            selectedProduct[item.id] = item;
                            });

                            return {
                                results:data.map((item)=>{
                                    return {
                                        id:item.id,
                                        text:item.name_product
                                    }
                                })
                            }
                    },
                    cache:true
                },
                minimumInputLength:3
            })

            $("#select2").on("change", function (e){
                let id = $(this).val(); 

                $.ajax({
                    type: "GET",
                    url: "{{ route('get-data.check-stock') }}",
                    data: {
                        id:id
                    },
                    dataType: "json",
                    success: function (response) {
                        $("#current_stock").val(response);
                    }
                });
            });

            $("#btn-add").on("click", function () {
                const selectedId = $("#select2").val();
                const qty =$("#qty").val();
                const currentStock = $("#current_stock").val();

                if(!selectedId || !qty) {
                    alert('Please select product and set qty');
                    return;
                }

                if(qty > currentStock) {
                    alert('Item qty not available ');
                    return;
                }
                
                let exist = false;
                $('#table-product tbody tr').each(function () {
                    // element == this
                    const rowProduct = $(this).find("td:first").text();
                    
                    if(rowProduct === products.name_product) {
                        let currentQty = parseInt($(this).find("td:eq(1)").text());
                        let newQty = currentQty + parseInt(qty);

                        $(this).find("td:eq").text(newQty);
                        exist = true;
                        return false;
                    }
                })

                if(!exist){
                    const row = `
                        <tr>
                           <td>${products.name_product}</td>
                           <td>${qty}</td>
                           <td>
                               <button class="btn btn-danger btn-sm btn-remove">
                                   <i class="fas fa-trash"></i>
                               </button>
                           </td>
                       </tr>
                    `
                    $("#table-product tbody").append(row);
                }

                $("#select2").val(null).trigger("change");
                $("#qty").val(null);
                $("#current_stock").val(null);

            });

            $("#table-product").on("click", ".btn-remove", function () {
                $(this).closest('tr').remove();
            });

            $("#form-penerimaan-barang").on("submit", function () {
                $("#data-hidden").html("");
            
                $("#table-product tbody tr").each(function (index, row) {
                    const nameProduct = $(row).find("td:eq(0)").text();
                    const qty = $(row).find("td:eq(1)").text();
                    const productId = $(row).data("id");

                    const inputProduct = `<input type="hidden" name="products[${index}]['name_product']" value="${nameProduct}" />`;
                    const inputQty     = `<input type="hidden" name="products[${index}]['qty']" value="${qty}" />`;

                    $("#data-hidden").append(inputProduct).append(inputQty); 
                });
            });
        });
       
    </script>
@endpush
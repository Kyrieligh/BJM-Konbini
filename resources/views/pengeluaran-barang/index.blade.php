@extends('layout.app')
@section('content_title', 'Pengeluaran Barang')
@section('content')
<div class="card">
    <x-alert :errors="$errors" />
    <form action="{{ route('pengeluaran-barang.store') }}" method="POST" id="form-pengeluaran-barang">        
        @csrf
        <div id="data-hidden"></div>
            <div class="d-flex align-items-center justify-content-between p-3 border-botton">
        <h4 class="h5">Pengeluaran Barang</h4>
        
    </div>
    <div class="card-body">
        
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
                    <label for="">Harga</label>
                    <input type="number" id="harga_jual" class="form-control mx-1" style="width: 100px" readonly>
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
    
</div>

</div>
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-9">
                <div class="card">
                    <div class="card-body"> 
                <table class="table table-sm" id="table-product">
            <thead>
                <tr>
                    <th>Name Product</th>
                    <th>Qty</th>
                    <th>Sub Total</th>
                    <th>Option</th>
                </tr>
            </thead>
            <tbody> </tbody>
                </table>
                </div>
                </div>
                <div class="col-3">
                    <div class="card">
                        <div class="card-body"> 
                                <div> 
                                    <label for="">Total</label>
                                    <input type="number" class="form-control" id="total" readonly> 
                                </div>
                                <div> 
                                    <label for="">Kembalian</label>
                                    <input type="number" class="form-control" id="kembalian" readonly> 
                                </div>
                                <div>
                                    <label for="">Amount Pay</label>
                                    <input type="number" class="form-control" name="bayar" id="bayar" min="1"> 
                                </div>
                                <div>
                                    <button type="submit" class="btn btn-primary w-100 mt-2">Save Transaction</button>
                                </div>
                        </div>
                    </div>
            </div>
        </div>
    </div>
    </form>
</div>

@endsection
@push('script')
    <script>
        $(document).ready(function () {
            let selectedProduct = {};

            function hitungTotal() {
                let total = 0;
                
                $('#table-product tbody tr').each(function() {
                    const subTotal = parseInt($(this).find('td:eq(3)').text()) ||0;
                    total += subTotal;
                });

                $("#total").val(total);
            }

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
                minimumInputLength:2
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
                $.ajax({
                    type: "GET",
                    url: "{{ route('get-data.check-harga') }}",
                    data: {
                        id:id
                    },
                    dataType: "json",
                    success: function (response) {
                        $("#harga_jual").val(response);
                    }
                });
            });

            $("#btn-add").on("click", function () {
                const selectedId = $("#select2").val();
                const qty =$("#qty").val();
                const currentStock = $("#current_stock").val();
                const product = selectedProduct[selectedId]; //tambahkan const product agar saat di tambahkan muncul
                const hargaJual = $('#harga_jual').val();
                const subTotal = parseInt(qty) * parseInt(hargaJual);

                //const product = $("#select2").select2('data')[0];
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
                    const rowProduct = $(this).find("td:first").text();
                    
                    if(rowProduct === product.name_product) {
                        let currentQty = parseInt($(this).find("td:eq(1)").text());
                        let newQty = currentQty + parseInt(qty);

                        $(this).find("td:eq(1)").text(newQty);
                        exist = true;
                        return false;
                    }
                })
                
                if(!exist){
                    const row = `
                        <tr data-id="${product.id}">
                           <td>${product.name_product}</td>
                           <td>${qty}</td>
                           <td>${hargaJual}</td>
                           <td>${subTotal}</td>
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
                $("#harga_jual").val(null);
                hitungTotal();

            });

            $("#table-product").on("click", ".btn-remove", function () {
                $(this).closest('tr').remove();
                hitungTotal();
            });

            $("#form-pengeluaran-barang").on("submit", function () {
                $("#data-hidden").html("");
            
                $("#table-product tbody tr").each(function (index, row) {
                    const productId     = $(row).data("id");
                    const nameProduct   = $(row).find("td:eq(0)").text();
                    const qty           = $(row).find("td:eq(1)").text();
                    const hargaJual     = $(row).find("td:eq(2)").text();
                    const subTotal      = $(row).find("td:eq(3)").text(); // perubahan dari eq(3) ke eq(2)

                    const inputProductId    = `<input type="hidden" name="product[${index}][product_id]" value="${productId}" />`;
                    const inputProduct      = `<input type="hidden" name="product[${index}][name_product]" value="${nameProduct}" />`;
                    const inputQty          = `<input type="hidden" name="product[${index}][qty]" value="${qty}" />`;
                    const inputhargaJual    = `<input type="hidden" name="product[${index}][harga_jual]" value="${hargaJual}" />`;
                    const inputSubTotal     = `<input type="hidden" name="product[${index}][sub_total]" value="${subTotal}" />`; 


                    $("#data-hidden").append(inputProduct).append(inputQty).append(inputProductId).append(inputSubTotal).append(inputhargaJual); 
                });
            });

            $("#bayar").on("input", function () {
                const total = parseInt($("#total").val()) || 0;
                const bayar = parseInt($(this).val()) || 0;
                const kembalian = bayar - total;

                $("#kembalian").val(kembalian);
            });
        });
       
    </script>
@endpush
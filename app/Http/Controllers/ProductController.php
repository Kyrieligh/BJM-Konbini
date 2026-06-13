<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;


class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        confirmDelete('Delete Data', 'Do you want to delete this data dude ? realy ?');
        return view('product.index', compact('products'));
    }

    public function store(Request $request)
    {
        $id = $request->id;
        $request->validate([
            'name_product'          =>  'required|unique:products,name_product,' . $id,
            "category_id"           =>  'required|exists:categories,id',
            "sales_price"           =>  'required|numeric|min:0',
            "payment_price"         =>  "required|numeric|min:0",
            "stock"                 =>  'required|numeric|min:0',
            "stock_minimal"         =>  "required|numeric|min:0",
            ],  [
                'name_product.required'             =>  'Name product must fill',
                'name_product.unique'               =>  'Name product is exist',
                'sales_price.required'               =>  'sales price must fill',
                'sales_price.numeric'                =>  'sales price must numeric',
                'sales_price.min'                    =>  'sales price minimal 0',
                'payment_price.required'         =>  'harga beli pokock must fill',
                'payment_price.numeric'          =>  'harga beli pokok fill with numeric',
                'payment_price.min'              =>  'harga beli pokock min 0',
                'category_id.required'              =>  'Category mandatory to fill',
                'category_id.exists'                 =>  'Category didnt valid',
                'stock.required'                    =>  'Stock mandatory to fll',
            ]);
        
        $newRequest = 
            [
                'id' => $id,
                'name_product'          =>  $request->name_product,
                'harga_jual'            =>  $request->sales_price,
                'harga_beli_pokok'      =>  $request->payment_price,
                'category_id'           =>  $request->category_id,
                'stock'                 =>  $request->stock,
                'stock_minimal'         =>  $request->stock_minimal,
                'is_active'             =>  $request->is_active ? true : false,
            ];

        if (!$id){
            // numberSKU may not return a value (void); call it to generate SKU
            // and only set sku here if it returns a non-null value.
            $generatedSku = Product::numberSKU();
            if ($generatedSku !== null) {
                $newRequest['sku'] = $generatedSku;
            }
        }

        Product::updateOrCreate(
            ['id' => $id],
            $newRequest
        );
        toast()->success('Data success to save');
        return redirect()->route('master-data.products.index');
    }

    public function destroy (String $id)
    {
        $product = Product::find($id);
        $product->delete();
        toast()->success('Success to deleted this data ');
        return redirect()->route('master-data.products.index');
    }
    
    public function getData ()
    {
        $search = request()->query('search');
        $query = Product::query();
        $product = $query->where('name_product', 'like', '%' . $search . '%')->get();
        return response()->json($product);
    }
    public function checkStock ()
    {
        $id = request()->query('id');
        
        $stock = Product::find($id)->stock;
        return response()->json($stock);  
    }

    public function checkHarga () // kesalahan nama method cekHarga yang benar checkHarga menyesuaikan dari web.php
    {
        $id = request()->query('id');
        $harga = Product::find($id)->harga_jual;
        return response()->json($harga);
    }
}

<?php

namespace App\View\Components\Product;

use Illuminate\View\Component;
use App\Models\Product;
use App\Models\Categories; // Menggunakan Categories sesuai Model Anda

class FormProduct extends Component
{
    
    /**
     * Create a new component instance.
    */
    public $id, $categories, $name_product, $sales_price, $payment_price, $stock, $stock_minimal, $is_active, $category_id;
    public function __construct($id = null)
    {
        //$this->id = $id;
        $this->categories = Categories::all();
        if ($id) {
            $product = Product::find($id);
            
            if ($product) {
                $this->id            = $product->id;
                $this->name_product  = $product->name_product;
                $this->sales_price   = $product->harga_jual;
                $this->payment_price = $product->harga_beli_pokok;
                $this->stock         = $product->stock;
                $this->stock_minimal = $product->stock_minimal;
                $this->is_active     = $product->is_active;
                $this->category_id   = $product->category_id;
            }
        }
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        return view('components.product.form-product');
    }
}
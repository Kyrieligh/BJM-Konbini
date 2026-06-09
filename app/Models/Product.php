<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'sku',
        'name_product',
        'harga_jual',
        'harga_beli_pokok',
        'category_id',
        'stock',
        'stock_minimal',
        'is_active'

    ];

    public static function numberSKU()
    {	
        //SKU-00001
        $prefix =   'SKU-';
        $maxId  =   self::max('id');
        $sku    =   $prefix . str_pad($maxId + 1, 5, '0', STR_PAD_LEFT);
        return $sku;
    }
}

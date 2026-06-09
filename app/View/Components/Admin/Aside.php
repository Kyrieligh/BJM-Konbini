<?php

namespace App\View\Components\Admin;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;


class Aside extends Component
{
    /**
     * Create a new component instance.
     */
    public $routes;
    public function __construct()
    {
        $this->routes = [
            [
                "label" => "Dashboard",
                "icon" => "fas fa-tachometer-alt",
                "route_name" => 'dashboard',
                "route_active" => 'dashboard',
                "is_dropdown" => false,
            ],
            [
                "label"         => "Master Data",
                "icon"          => "fas fa-database",
                "route_active"  => 'master-data.*',
                "is_dropdown"   => true,
                 "dropdowns"    => 
                 [
                    [
                        "label" => "Categories",
                        "route_active" => 'master-data.categories.*',
                        "route_name" => 'master-data.categories.index',
                    ],
                    [
                        "label" => "Products",
                        "route_active" => 'master-data.products.*',
                        "route_name" => 'master-data.products.index',
                    ],
                 ]
            ],
            [
                "label" => "Penerimaan Barang",
                "icon" => "fas fa-truck-loading",
                "route_name" => 'penerimaan-barang.index',
                "route_active" => 'penerimaan-barang.*',
                "is_dropdown" => false
            ],
        ];
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.admin.aside');
    }
}

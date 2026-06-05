<?php

namespace App\View\Components\Categories;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\Categories;

class FormCategories extends Component
{
    /**
     * Create a new component instance.
     */
    public $id, $name_category, $description;
    public function __construct($id = null)
    {
        if($id) {
            $category = Categories::find($id);
            $this->id = $category->id;
            $this->name_category = $category->name_category;
            $this->description = $category->description;
        }
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.categories.form-categories');
    }
}

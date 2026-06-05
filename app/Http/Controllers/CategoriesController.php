<?php

namespace App\Http\Controllers;

use App\Models\Categories;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoriesController extends Controller
{
    //

    public function index()
    {
        $categories = Categories::all();
        confirmDelete('Delete Data', 'Are you sure you want to delete this data ?', 'Yes, Delete', 'No, Cancel');
        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $id = $request->id;
        $request->validate([
            'name_category' => 'required|unique:categories,name_category,' . $id,
            'description' => 'required|max:100|min:10',
        ], [
            'name_category.required' => 'Name category is required',
            'name_category.unique' => 'Name category must be unique',
            'description.required' => 'Description is required',
            'description.max' => 'Description must be less than 100 characters',
            'description.min' => 'Description must be at least 10 characters',
        ]);
        
        Categories::updateOrCreate(
            ['id' => $id],
            [
                'name_category' => $request->name_category,
                'slug' => Str::slug($request->name_category),
                'description' => $request->description,
            ]
        );
        toast()->success('Data category berhasil disimpan');
        return redirect()->route('master-data.categories.index');
    }

    public function destroy(String $id)
    {
        $category = Categories::find($id);
        $category->delete();
        toast()->success('Data category berhasil dihapus');
        return redirect()->route('master-data.categories.index');
    }
}

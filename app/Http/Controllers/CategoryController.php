<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categoriess=Category::paginate(1);
        return view("Categories.index", compact("categoriess"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return view('Categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request , Category $categories)
    {
        $info=$request->all();
        $info['slug']=Str::slug($request->name_uz);
        $categories->create($info);
        return redirect()->route('categories.index'); 
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        return view("Categories.show", compact("category"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(String $id)
    {
        $categories=Category::FindOrFail($id);
        return view("Categories.edit", compact("categories"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $info=$request->all();
        $info['slug']=Str::slug($request->name_uz);
        $category->update($info);
        return redirect()->route("categories.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Category $category)
    {
       $category->delete($request->all());
       return redirect()->route("categories.index"); 
    }
}

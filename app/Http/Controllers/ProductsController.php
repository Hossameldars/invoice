<?php

namespace App\Http\Controllers;

use App\Models\products;
use App\Models\sections;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = products::all();
        $sections= sections::all();
        return view('Dashboard.products.index', compact('products','sections'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
      sections::all();
      return view('Dashboard.products.create', compact('sections'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|unique:products|max:255',
            'section_id' => 'required',
        ],[
            'name.required' =>'يرجي ادخال اسم المنتج',
            'name.unique' =>'اسم المنتج مسجل مسبقا',
            'section_id.required' =>'يرجي ادخال اسم القسم',
        ]);

        products::create([
            'name' => $request->name,
            'section_id' => $request->section_id,
            'description' => $request->description,
            
        ]);

        session()->flash('Add', 'تم اضافة المنتج بنجاح ');
        return redirect('/products')->with('success', 'تم اضافة المنتج  بنجاح');;
    }

    /**
     * Display the specified resource.
     */
    public function show(products $products)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string  $id)
    {
        $product=products::findOrFail($id);
        $sections= sections::all();
        return view('Dashboard.products.edit', compact('product','sections'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
      
        $this->validate($request, [
            'name' => 'required|max:255|unique:products,name,'.$id,
            'section_id' => 'required',
        ],[
            'name.required' =>'يرجي ادخال اسم المنتج',
            'name.unique' =>'اسم المنتج مسجل مسبقا',
            'section_id.required' =>'يرجي ادخال اسم القسم',
        ]);

        $pro=products::findOrFail($id);
        $pro->update([
            'name' => $request->name,
            'section_id' => $request->section_id,
            'description' => $request->description,
        ]);

        session()->flash('edit', 'تم تعديل المنتج بنجاح ');
        return redirect('/products')->with('success', 'تم تعديل المنتج  بنجاح');;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pro=products::findOrFail($id);
        $pro->delete();
        //session()->flash('delete', 'تم حذف المنتج بنجاح ');
        return redirect('/products')->with('error', 'تم حذف المنتج  بنجاح');
    }
}

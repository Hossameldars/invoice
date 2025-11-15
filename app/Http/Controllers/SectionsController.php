<?php

namespace App\Http\Controllers;

use App\Models\Sections;
use App\Mail\InvoiceMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class SectionsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      $sections=Sections::all();
        return view('Dashboard.sections.index',compact('sections')); // Assuming you have a view for listing sections
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
  
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
     $validatedData = $request->validate([
          'name'=>'required|unique:sections|max:255',
          'description'=>'required',
        ],[
          'name.required'=>'ادخل اسم القسم ',
          'name.unique'=>'اسم القسم موجود مسبقا ',
          'description.required'=>'ادخل وصف القسم ',
        ]);
    $s= sections::create([
            'name'=>$request->name,
            'description'=>$request->description,
            'created_by'=>auth()->user()->name,
        ]);
        $t =$request->id;
        
  //  Mail::to('hossasnn423@gmail.com')->send(new InvoiceMail($t));
        return redirect()->route('sections.index')->with('success','تم اضافه القسم بنجاح');
    }
    

    /**
     * Display the specified resource.
     */
    public function show(Sections $sections)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit( $id)
    {
      $section=  sections::findOrFail($id);
        return view('Dashboard.sections.edit',compact('section'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
      $validatedData = $request->validate([
          'name'=>'required|max:255|unique:sections,name,'.$id,
          'description'=>'required',
        ],[
          'name.required'=>'ادخل اسم القسم ',
          'name.unique'=>'اسم القسم موجود مسبقا ',
          'description.required'=>'ادخل وصف القسم ',
        ]);
         $s=sections::findOrFail($id);
      $s->update([
            'name'=>$request->name,
            'description'=>$request->description,
            'created_by'=>auth()->user()->name,
        ]);
        return redirect()->route('sections.index')->with('success','تم تعديل القسم بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $s=sections::findOrFail($id);
        $s->delete();
        return redirect()->back()->with('success','تم حذف القسم بنجاح');
    }
}

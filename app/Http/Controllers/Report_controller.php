<?php

namespace App\Http\Controllers;

use App\Models\Invoices;
use App\Models\Sections;
use Illuminate\Http\Request;

class Report_controller extends Controller
{
    
    public function index()
    {
        return view('Dashboard.Report.index');
    
      }
      public function Search_invoices(request $request)
      {
     $redio = $request->rdio;
     //الحاله الاولي 
      if ($redio == 1) {
        if ($request->type && $request->start_at =='' && $request->end_at =='')
        {
          $type = $request->type;
          $invoices = Invoices::where('Status','=',$request->type)->get();  
          return view('Dashboard.Report.index', compact( 'invoices','type') );
        }
      else if ($request->type && $request->start_at && $request->end_at ){
        $start_at = date($request->start_at);
           $end_at= date($request->end_at);
        $type = $request->type;
        $invoices = Invoices::whereBetween('invoice_date',[$start_at,$end_at])
        ->where('Status','=',$request->type)
        ->get();
        // return view('Dashboard.Report.index', compact( 'invoices', 'start_at', 'end_at','type') );
          return $invoices;
        //  return $request;
          
        
      }
      else if ($request->start_at  && $request->end_at  && $request->type=='')
        {
          $start_at = date($request->start_at);
           $end_at= date($request->end_at);
           
        //  $invoices = Invoices::whereBetween('invoice_date',[$start_at,$end_at])->get();
        //  return view('Dashboard.Report.index',  compact( 'invoices', 'start_at', 'end_at'));
      $invoices = Invoices::where('invoice_date',$start_at)->get();
      //  return $request;
             return $invoices;
        }
        else
        {
          return redirect()->back();
      }
      
          
    
      }
      if ($redio ==2 )
      {
           $invoices = Invoices::where('invoice_number', $request->invoice_number)->get();
           return view('Dashboard.Report.index', compact( 'invoices'));
      }
    
      }
      public function index_customer()
      {
        $sections =Sections::all();
        

        return view('Dashboard.Report.Customer_reports',compact('sections'));
      }
        public function Search_customers(Request $request){


// في حالة البحث بدون التاريخ
      
     if ($request->Section && $request->product && $request->start_at =='' && $request->end_at=='') {

       
      $invoices = invoices::where('section_id','=',$request->Section)->where('product','=',$request->product)->get();
      $sections = sections::all();
       return view('Dashboard.Report.Customer_reports',compact('sections','invoices'));

    
     }


  // في حالة البحث بتاريخ
     
     else {
       
       $start_at = date($request->start_at);
       $end_at = date($request->end_at);

      $invoices = invoices::whereBetween('invoice_Date',[$start_at,$end_at])->where('section_id','=',$request->Section)->where('product','=',$request->product)->get();
       $sections = sections::all();
       return view('Dashboard.Report.Customer_reports',compact('sections','invoices'));

      
     }
     
  
    
    }
    }

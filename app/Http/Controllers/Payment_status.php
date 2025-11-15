<?php

namespace App\Http\Controllers;

use App\Models\Invoices;
use Illuminate\Http\Request;

class Payment_status extends Controller
{
  public function paid() {
      // Logic to retrieve and display paid invoices
      $invoices = Invoices::where('Value_status', 1)->get();
      return view('Dashboard.Payment_status.paid_invoices',compact('invoices')); // Adjust the view name as necessary
  }
  public function unpaid() {
      // Logic to retrieve and display unpaid invoices
      $invoices = Invoices::where('Value_status', 2)->get();
      return view('Dashboard.Payment_status.unpaid_invoices',compact('invoices')); // Adjust the view name as necessary
  }
  public function partially_paid() {
      // Logic to retrieve and display partially paid invoices
      $invoices = Invoices::where('Value_status', 3)->get();
      return view('Dashboard.Payment_status.partially_paid',compact('invoices')); // Adjust the view name as necessary
  }
  public function archive() {
      // Logic to retrieve and display archived invoices
      $invoices = Invoices::onlyTrashed()->get(); // Assuming you are using soft deletes
      return view('Dashboard.Payment_status.archive',compact('invoices')); // Adjust the view name as necessary
  }
  ///الخذف الفاتورة نهائيا
  public function delete_invoice($id) {
      $in =(int)$id;
      
     Invoices::withTrashed()->where('id', $in)->forceDelete();
      return redirect('archive')->with('success', value: 'Invoice deleted successfully.');
      
  }
  public function restore($id) 
  {
  $invoice = Invoices::withTrashed()->where('id',$id)->restore();
 
  //$invoice->restore();
 return redirect('archive')->with('success', value: 'Invoice deleted successfully.');
  
  }
  
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Invoices;
use App\Mail\InvoiceMail;
use Illuminate\Http\Request;
use App\Models\invoices_details;
use App\Notifications\InvoicePaid;
use Illuminate\Support\Facades\DB;
use App\Models\invoice_attachments;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Notification;

class InvoicesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      $invoices = Invoices::all(); // Fetch all invoices from the database
    return view('Dashboard.invoices.index',compact('invoices')); // Assuming you have a view for listing invoices
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
      $sections = \App\Models\Sections::all(); // Fetch sections from the database
        return view('Dashboard.invoices.create',compact('sections')); // Assuming you have a view for creating an invoice
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      $s=invoices::create([
         "invoice_number" => $request->invoice_number,
         "invoice_date" => $request->invoice_date,
         "Due_date" => $request->Due_date,
         "product" => $request->product,
         'section_id' => $request->section_id,
          'Amount_collection' => $request->Amount_collection,
          'Amount_Commission' => $request->Amount_Commission,
          'Discount' => $request->Discount,
          'Rate_Vat' => $request->Rate_Vat,
          'Value_Vat' => $request->Value_Vat,
          'Total' => $request->Total,
          'Status' => 'غير مدفوعة',
          'Value_status' => 2,
          'note' => $request->note,
          'user' => (auth()->user()->name),
          // 'Payment_date' => $request->Payment_date,
          
        ]);
        
         $invoice_id = Invoices::latest()->first()->id;
         invoices_details::create([
          'invoice_id' => $invoice_id,
          'invoice_number' => $request->invoice_number,
          'product' => $request->product,
          'section_id' => $request->section_id,
          'status' => 'غير مدفوعة',
          'status_value' => 2,
          'note' => $request->note,
          'user' => (auth()->user()->name),
         ]); 
         if($request->hasFile('pic'))
         {
          $invoice_id = Invoices::latest()->first()->id;
          $image = $request->file('pic');
          $file_name = $image->getClientOriginalName();
          $request->pic->move(public_path('Attachments/'), $file_name);
          $invoices_number = $request->invoice_number;
  
          DB::table('invoice_attachments')->insert([
              'file_name' => $file_name,
              'invoice_id' => $invoice_id,
              'invoice_number' => $invoices_number,
              'Created_by' => (auth()->user()->name),
              'created_at' => date('Y-m-d H:i:s')
          ]);
         }
         Mail::to('hossasnn423@gmail.com')->send(new InvoiceMail($invoice_id));
              $invoice = Invoices::latest()->first();
            //  $users=User::where('id','!=',auth()->user()->id)->get();
            $users= Auth::user();
         Notification::send($users,new InvoicePaid($invoice));
        //session()->flash('Add', 'تم اضافة الفاتورة بنجاح ');
        return redirect('/invoices')->with('success', 'Invoice created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show( $id)
    {
              $invoices = Invoices::findOrFail($id);
              return view('Dashboard.invoices.update_statu',compact('invoices')); // Fetch all invoices from the database
    }
 
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $invoice = Invoices::findOrFail($id);
        $sections = \App\Models\Sections::all(); // Fetch sections from the database
        return view('Dashboard.invoices.edit', compact('invoice', 'sections')); // Assuming you
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
      $invoices = Invoices::findOrFail($id);
        $invoices->update([
         "invoice_number" => $request->invoice_number,
         "invoice_date" => $request->invoice_date,
         "Due_date" => $request->Due_date,
         "product" => $request->product,
         'section_id' => $request->section_id,
          'Amount_collection' => $request->Amount_collection,
          'Amount_Commission' => $request->Amount_Commission,
          'Discount' => $request->Discount,
          'Rate_Vat' => $request->Rate_Vat,
          'Value_Vat' => $request->Value_Vat,
          'Total' => $request->Total,
          // 'Status' => 'غير مدفوعة',
          // 'Value_status' => 2,
          'note' => $request->note,
          // 'user' => (auth()->user()->name),
          // 'Payment_date' => $request->Payment_date,
          
        ]);
          // protected $fillable = ['invoice_id', 
          // 'invoice_number', 'product', 'section_id', 
          // 'Status', 'status_value', 'note', 'user'];
        $details = invoices_details::findOrFail($id) ;
        $details->update([
          'invoice_id' => $id,
          'invoice_number' => $request->invoice_number,
          'product' => $request->product,
          'section_id' => $request->section_id,
          // 'status' => 'غير مدفوعة',
          // 'status_value' => 2,
          'note' => $request->note,
         'user' => (auth()->user()->name),
         ]); 
         if($request->hasFile('pic'))
         {
          $image = $request->file('pic');
          $file_name = $image->getClientOriginalName();
          $request->pic->move(public_path('Attachments/'.$id), $file_name);
          $invoices_number = $request->invoice_number;
  
          DB::table('invoice_attachments')->insert([
              'file_name' => $file_name,
              'invoice_id' => $id,
              'invoice_number' => $invoices_number,
              'Created_by' => (auth()->user()->name),
              'created_at' => date('Y-m-d H:i:s')
          ]);
         }
        return redirect('/invoices')->with('success', value: 'تم تعديل الفاتورة بنجاح ');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
      $invoices= Invoices::findOrFail($id);

      $atta=invoice_attachments::where('invoice_id',$id)->first();
      if(!empty($atta->invoice_id))
    { Storage::disK('public')->deleteDirectory($atta->file_name);}
    $invoices->delete();

      return redirect('/invoices')->with('success', value: 'تم حذف الفاتورة بنجاح ');
    }
    public function getproducts($id)
    {
      $products=DB::table('products')->where('section_id', $id)->pluck('name', 'id');
      //  $products = \App\Models\Products::where('section_id', $id)->pluck('product_name', 'id');
        return response()->json($products);
    }
    public function tabinvoice($id)
    {
               return $id;
    }
     public function update_status(Request $request ,$id)
     {
        $invoices = Invoices::findOrFail($id);
          $de = invoices_details::where('invoice_id',$id)->first(); 
        if($request->Status === 'مدفوعة')
        {
          $invoices->update([
            'Status' => $request->Status,
            'Value_status' => 1,
            'Payment_date' => $request->Payment_date,
          ]);
        
          $de->update([
            'invoice_id' => $request->invoice_id,
            'invoice_number' => $invoices->invoice_number,
            'product' => $invoices->product,
            'section_id' => $invoices->section_id,
            'status' => $request->Status,
            'status_value' => 1,
            'note' => $request->note,
            'user' => (auth()->user()->name),
           ]); 
        }
        else
        {
          $invoices->update([
            'Status' => $request->Status,
            'Value_status' => 3,
            'Payment_date' => $request->Payment_date,
          ]);

          $de->update ([
            'invoice_id' => $id,
            'invoice_number' => $invoices->invoice_number,
            'product' => $invoices->product,
            'section_id' => $invoices->section_id,
            'status' => $request->Status,
            'status_value' => 3,
            'note' => $request->note,
            'user' => (auth()->user()->name),
           ]); 
        }
        return redirect('/invoices')->with('success', value: 'تم تعديل حالة الفاتورة بنجاح ');
     }
     public function print_invoice($id)
     {
      $invoices = Invoices::findOrFail($id);
      return view('Dashboard.invoices.Print_invoice',compact('invoices'));
     }
     public function ReadAll ()
     {
       $user=Auth::user();
       if($user->unreadNotifications)
       {
        $user->unreadNotifications->markAsRead();
       }
     }
     public function ReadMark($id)
    {
  
    $invoice=  invoices::findOrFail($id);
    $det= $invoice->invoice_number;
    $attachment= invoice_attachments::where('invoice_number',$det)->first();
    $details= invoices_details::where('invoice_number',$det)->first();
     //return response()->json($details);
      $user=Auth::user();
      $notification = $user->notifications()->where('data->id', $id)->first();
      $notification->update(['read_at' => now()]);
      return view('Dashboard.invoices.tab',compact('invoice','details','attachment'));
    }
}

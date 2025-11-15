<?php

namespace App\Http\Controllers;

use App\Models\invoices;
use Illuminate\Http\Request;
use App\Models\invoices_details;
use App\Models\invoice_attachments;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class TabController extends Controller
{
    public function getdetails($id)
    {
  
    $invoice=  invoices::findOrFail($id);
    $det= $invoice->invoice_number;
    $attachment= invoice_attachments::where('invoice_number',$det)->first();
    $details= invoices_details::where('invoice_number',$det)->first();
     //return response()->json($details);
      return view('Dashboard.invoices.tab',compact('invoice','details','attachment'));
    }
    public function view_att($id, $name)
{

        $filePath = public_path('Attachments/' . '/' . $name);
        
        if (file_exists($filePath)) {
            return response()->file($filePath);
        }
        dd('file not found'); 
      //  return back()->with('error', 'الملف غير موجود');
}
public function download($id, $name)
{

  $filePath = public_path('Attachments/'  . '/' . $name);
        
        if (file_exists($filePath)) {
            return response()->download($filePath, $name);
        }
        dd('file not found');
      //  return back()->with('error', 'الملف غير موجود');

}
// public function delete_file($id, $name)
// {
//   $filePath = public_path('Attachments/'  . '/' . $name);
        
//         if (file_exists($filePath)) {
//             unlink($filePath);
//             invoice_attachments::where('id', $id)->delete();
//             return back()->with('success', 'تم حذف الملف بنجاح');
//         }
//         dd('file not found');
//       //  return back()->with('error', 'الملف غير موجود');

// }
    public function deleteFile($id, $name)
    {
      
            // البحث عن المرفق
            $attachment = Invoice_Attachments::where('id', $id)
              ->where('file_name', $name)->first();
            
            if (!$attachment) {
                return back()->with('error', '❌ المرفق غير موجود');
            }
            
            // مسار الملف
            $filePath = public_path('Attachments/'  . '/' . $attachment->file_name);
            
            // حذف الملف من المجلد
            if (File::exists($filePath)) {
                File::delete($filePath);
            }
          
            // حذف من قاعدة البيانات
            $attachment->delete();
            return back()->with('success', '✅ تم حذف المرفق بنجاح!');
            
        
          
        
    }
    
}

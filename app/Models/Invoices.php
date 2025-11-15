<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Section;
use Illuminate\Database\Eloquent\SoftDeletes;
class Invoices extends Model
{
  use SoftDeletes;
    use HasFactory;
    protected $table = 'invoices';
  //  protected $fillable = ['invoice_number', 'invoice_date', 'due_date', 'prodect', 'section', 'discount', 'rate_vat', 'value_vat', 'total', 'status', 'value_status', 'note', 'user'];
    protected $fillable =['invoice_number',
     'invoice_date', 
     'Due_date', 
     'product', 'section_id'
     , 'Amount_collection',
      'Amount_Commission', 'Discount',
       'Rate_Vat', 'Value_Vat', 'Total',
        'Status', 'Value_status', 'note',
         'Payment_date', 'user','deleted_at']; 

public function section()
{
    return $this->belongsTo(Sections::class);
}
public function invoicesDetails()
{

    return $this->hasone(invoices_details::class, 'invoice_id');
}
  
          

  }


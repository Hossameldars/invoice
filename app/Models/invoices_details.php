<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class invoices_details extends Model
{
    use HasFactory;
    protected $table = 'invoices_details';
    protected $fillable = ['invoice_id', 'invoice_number', 'product', 'section_id', 'Status', 'status_value', 'note', 'user'];
    public function invoice() 
    {
        return $this->belongsTo(Invoices::class);
    }
}

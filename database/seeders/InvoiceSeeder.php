<?php

namespace Database\Seeders;

use App\Models\Invoices;
use Illuminate\Database\Seeder;
use App\Models\invoices_details;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class InvoiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * جميع الفواتير غير مدفوعة
     * status = 'غير مدفوعة'
     * value_status = 2
     * payment_date = null
     */
    public function run(): void
    {
        // فاتورة 1: غير مدفوعة
        Invoices::create([
            'invoice_number' => 'INV-001',
            'invoice_date' => '2023-01-15',
            'due_date' => '2023-02-15',
            'product' => 'منتج بنك الاسكندرية',
            'section_id' => 1,
            'amount_collection' => 1000.00,
            'amount_commission' => 50.00,
            'discount' => 0.00,
            'value_vat' => 150.00,
            'rate_vat' => 15,
            'total' => 1200.00,
            'status' => 'غير مدفوعة',
            'value_status' => 2,
            'note' => 'فاتورة بنك الاسكندرية - قيد الانتظار',
            'payment_date' => null,
            'user' => 'admin',
        ]);
        // $u =Auth::user()->name;
        $invoice_id = Invoices::latest()->first()->id;
         invoices_details::create([
          'invoice_id' => $invoice_id,
          'invoice_number' => 'INV-001',
          'product' =>'منتج بنك الاسكندرية',
          'section_id' => 1,
          'status' => 'غير مدفوعة',
          'status_value' => 2,
          'note'=>'فاتورة بنك الاسكندرية - قيد الانتظار',
          'user' => 'hossam'
         ]); 

        // فاتورة 2: غير مدفوعة
        Invoices::create([
            'invoice_number' => 'INV-002',
            'invoice_date' => '2023-02-10',
            'due_date' => '2023-03-10',
            'product' => 'منتج بنك مصر',
            'section_id' => 2,
            'amount_collection' => 2500.00,
            'amount_commission' => 125.00,
            'discount' => 100.00,
            'value_vat' => 357.50,
            'rate_vat' => 15,
            'total' => 2882.50,
            'status' => 'غير مدفوعة',
            'value_status' => 2,
            'note' => 'فاتورة بنك مصر - قيد الانتظار',
            'payment_date' => null,
            'user' => 'admin',
        ]);


          $invoice_id = Invoices::latest()->first()->id;
         invoices_details::create([
          'invoice_id' => $invoice_id,
          'invoice_number' => 'INV-002',
            'product' => 'منتج بنك مصر',
            'section_id' => 2,
          'status' => 'غير مدفوعة',
          'status_value' => 2,
        'note' => 'فاتورة بنك مصر - قيد الانتظار',
          'user' => 'hossam'
         ]); 


        // فاتورة 3: غير مدفوعة
        Invoices::create([
            'invoice_number' => 'INV-003',
            'invoice_date' => '2023-03-05',
            'due_date' => '2023-04-05',
            'product' => 'منتج بنك القاهرة',
            'section_id' => 3,
            'amount_collection' => 1500.00,
            'amount_commission' => 75.00,
            'discount' => 50.00,
            'value_vat' => 217.50,
            'rate_vat' => 15,
            'total' => 1742.50,
            'status' => 'غير مدفوعة',
            'value_status' => 2,
            'note' => 'فاتورة بنك القاهرة - قيد الانتظار',
            'payment_date' => null,
            'user' => 'admin',
        ]);
  $invoice_id = Invoices::latest()->first()->id;
         invoices_details::create([
          'invoice_id' => $invoice_id,
          'invoice_number' => 'INV-003',
         'product' => 'منتج بنك القاهرة',
            'section_id' => 3,
          'status' => 'غير مدفوعة',
          'status_value' => 2,
        'note' => 'فاتورة بنك القاهرة - قيد الانتظار',
          'user' => 'hossam'
         ]); 
        // فاتورة 4: غير مدفوعة
        Invoices::create([
            'invoice_number' => 'INV-004',
            'invoice_date' => '2023-01-15',
            'due_date' => '2023-02-15',
            'product' => 'منتج بنك الاسكندرية',
            'section_id' => 1,
            'amount_collection' => 1000.00,
            'amount_commission' => 50.00,
            'discount' => 0.00,
            'value_vat' => 75.00,
            'rate_vat' => 15,
            'total' => 1125.00,
            'status' => 'غير مدفوعة',
            'value_status' => 2,
            'note' => 'فاتورة تجريبية - قيد الانتظار',
            'payment_date' => null,
            'user' => 'admin',
        ]);
  $invoice_id = Invoices::latest()->first()->id;
         invoices_details::create([
          'invoice_id' => $invoice_id,
          'invoice_number' => 'INV-004',
          'product' =>'منتج بنك الاسكندرية',
          'section_id' => 1,
          'status' => 'غير مدفوعة',
          'status_value' => 2,
          'note'=>'فاتورة تجريبية - قيد الانتظار',
          'user' => 'hossam'
         ]);
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index() {
        $invoices_unpaid = \App\Models\invoices::where('Status', 'غير مدفوعة')->sum('Total');
        $invoices_part = \App\Models\invoices::where('Status', 'مدفوعة جزئيا')->sum('Total');
        $invoices_paid = \App\Models\invoices::where('Status', "مدفوعة")->sum('Total');
        $invoices_unpaid_count = \App\Models\invoices::where('Status', 'غير مدفوعة')->count();
        $invoices_part_count = \App\Models\invoices::where('Status', 'مدفوعة جزئيا')->count();
        $invoices_paid_count = \App\Models\invoices::where('Status', "مدفوعة")->count();
        $users = \App\Models\User::count();
        $invoices_count = \App\Models\invoices::count();   
        // ExampleController.php
$chartjs = app()->chartjs
    ->name('barChartTest')
    ->type('bar')
    ->size(['width' => 400, 'height' => 200])
    ->labels(['كل الفواتير', 'المدفوعة', 'المدفوعة جزئيا', 'غير مدفوعة'])
    ->datasets([
        [
            'label' => 'كل الفواتير',
            'backgroundColor' => '#36A2EB',
            'data' => [$invoices_count, 0, 0, 0] // فقط العمود الأول
        ],
        [
            'label' => 'الفاتورة المدفوعة',
            'backgroundColor' => '#50c775',
            'data' => [0, $invoices_paid_count, 0, 0] // فقط العمود الثاني
        ],
        [
            'label' => 'الفاتورة المدفوعة جزئيا',
            'backgroundColor' => '#FFCE56',
            'data' => [0, 0, $invoices_part_count, 0] // فقط العمود الثالث
        ],
        [
            'label' => 'الفاتورة الغير مدفوعة',
            'backgroundColor' => '#FF6384',
            'data' => [0, 0, 0, $invoices_unpaid_count] // فقط العمود الرابع
        ]
    ])
    ->options([
        'scales' => [
            'yAxes' => [
                [
                    'ticks' => [
                        'beginAtZero' => true
                    ]
                ]
            ]
        ]
    ]);
     $chartjs_2 = app()->chartjs
            ->name('pieChartTest')
            ->type('pie')
            ->size(['width' => 340, 'height' => 200])
            ->labels(['الفواتير الغير المدفوعة', 'الفواتير المدفوعة','الفواتير المدفوعة جزئيا'])
            ->datasets([
                [
                    'backgroundColor' => ['#ec5858', '#81b214','#ff9642'],
                    'data' => [$invoices_unpaid_count, $invoices_paid_count,$invoices_part_count]
                ]
            ])
            ->options([
                'responsive' => true,
                'legend' => [
                    'display' => true,
                    'position' => 'bottom'
                ]
            ]);

 // example.blade.php

// <div style="width:75%;">
//     {!! $chartjs->render() !!}
// </div>
        return view('Dashboard.index',compact ('invoices_unpaid','invoices_part',
        'invoices_paid','invoices_unpaid_count','invoices_part_count'
        ,'invoices_paid_count','invoices_count','chartjs','chartjs_2'));
    }
} 
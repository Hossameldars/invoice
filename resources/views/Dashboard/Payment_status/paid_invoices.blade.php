@extends('Dashboard.layouts.master')
@section('title')
الفواتير 
   @stop
@section('css')
<!-- Internal Data table css -->
<link href="{{URL::asset('Dashboard/plugins/datatable/css/dataTables.bootstrap4.min.css')}}" rel="stylesheet" />
<link href="{{URL::asset('Dashboard/plugins/datatable/css/buttons.bootstrap4.min.css')}}" rel="stylesheet">
<link href="{{URL::asset('Dashboard/plugins/datatable/css/responsive.bootstrap4.min.css')}}" rel="stylesheet" />
<link href="{{URL::asset('Dashboard/plugins/datatable/css/jquery.dataTables.min.css')}}" rel="stylesheet">
<link href="{{URL::asset('Dashboard/plugins/datatable/css/responsive.dataTables.min.css')}}" rel="stylesheet">
<link href="{{URL::asset('Dashboard/plugins/select2/css/select2.min.css')}}" rel="stylesheet">
<style>
    /* التعديلات الجديدة فقط */
    #example1 {
        width: 100% !important;
        margin: 0 auto;
    }
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    /* تصميم 1: أزرار مع تأثيرات ظل حديثة */
        .buttons-container-v1 {
            display: flex;
            gap: 12px;
            align-items: center;
            justify-content: center;
        }

        .btn-modern {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 16px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            min-width: 44px;
            height: 44px;
        }

        .btn-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent 30%, rgba(255,255,255,0.3) 50%, transparent 70%);
            transform: translateX(-100%);
            transition: transform 0.6s;
        }

        .btn-modern:hover::before {
            transform: translateX(100%);
        }

        .btn-edit-v1 {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-edit-v1:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
        }

        .btn-delete-v1 {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.4);
        }

        .btn-delete-v1:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 107, 107, 0.6);
        }

        /* تصميم 2: أزرار بحدود ملونة */
        .buttons-container-v2 {
            display: flex;
            gap: 15px;
            align-items: center;
            justify-content: center;
        }

        .btn-outlined {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 18px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            border: 2px solid;
            background: transparent;
            cursor: pointer;
            position: relative;
            min-width: 120px;
            height: 48px;
        }

        .btn-edit-v2 {
            border-color: #3b82f6;
            color: #3b82f6;
        }

        .btn-edit-v2:hover {
            background: #3b82f6;
            color: white;
            transform: scale(1.05);
        }

        .btn-delete-v2 {
            border-color: #ef4444;
            color: #ef4444;
        }

        .btn-delete-v2:hover {
            background: #ef4444;
            color: white;
            transform: scale(1.05);
        }
</style>
@endsection

@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto"style="color: #5D9CEC;">الفواتير </h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/  قائمة الفواتير المدفوعة</span>
						</div>
					</div>
					<div class="d-flex my-xl-auto right-content">
						<div class="pr-1 mb-3 mb-xl-0">
							
						</div>
						<div class="pr-1 mb-3 mb-xl-0">
							
						</div>
						<div class="pr-1 mb-3 mb-xl-0">
													</div>
						<div class="mb-3 mb-xl-0">
							<div class="btn-group dropdown">
								
								
								</button>
								<div class="dropdown-menu dropdown-menu-left" aria-labelledby="dropdownMenuDate" data-x-placement="bottom-end">
									
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- breadcrumb -->
@endsection

@section('content')
				<!-- row -->
				<div class="row">
          <div class="row row-sm">
            <div class="col-xl-12">
              <div class="card">
                <div class="card-header pb-0">
                  <div class="d-flex justify-content-between">
                    <div  class="row justify-content-center mt-4">
                      <div class="col-md-10 d-flex justify-content-end">
    
</div>
                  
                  </div>
                  <!-- /resources/views/post/create.blade.php -->



@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Create Post Form -->
                
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table text-md-nowrap" id="example1" style="width:100%">
                      <thead>
                        <tr>
                          
                          {{-- <th class="wd-15p border-bottom-0">id</th> --}}
                          <th class="wd-15p border-bottom-0">رقم الفاتورة </th>
                          <th class="wd-15p border-bottom-0">تاريخ الفاتوره </th>
                          <th class="wd-15p border-bottom-0">تاريخ الاستحقاق </th>
                          <th class="wd-20p border-bottom-0">المنتج</th>
                          <th class="wd-15p border-bottom-0">القسم</th>
                          <th class="wd-10p border-bottom-0">مبلغ التحصيل</th>
                          <th class="wd-10p border-bottom-0">الخصم</th>
                          <th class="wd-25p border-bottom-0">نسبه الضريبه </th>
                          <th class="wd-25p border-bottom-0">قيمه الضريبه</th>
                          <th class="wd-25p border-bottom-0">الجمالي</th>
                          <th class="wd-25p border-bottom-0">الحاله</th>
                            <th class="wd-25p border-bottom-0">الملاحظات</th>
                          <th class="wd-25p border-bottom-0">العمليات</th>

                          
                        </tr>
                      </thead>
                      <tbody>
                        @foreach ($invoices as $invoice)
                        <tr>
                  {{-- protected $fillable = ['invoice_number', 'invoice_date', 'Due_date', 'product', 'section_id', 'Amount_collection', 'Amount_Commission', 'Discount', 'Rate_Vat', 'Value_Vat', 'Total', 'Status', 'Value_status', 'note', 'Payment_date', 'user'];           --}}
                          <td>{{ $invoice->invoice_number }}</td>
                          <td>{{ $invoice->invoice_date }}</td>
                          <td>{{ $invoice->Due_date }}</td>
                          <td>{{ $invoice->product }}</td>
                          <td><a href="{{ route('invoice_details',$invoice->id) }}">{{ $invoice->Section->name }}</a></td>
                          <td>{{ $invoice->Amount_collection }}</td>
                          <td>{{ $invoice->Discount }}</td>
                          <td>{{ $invoice->Rate_Vat }}</td>
                          <td>{{ $invoice->Value_Vat }}</td>
                          <td>{{ $invoice->Total }}</td>
                          <td>
                            @if ($invoice->Status === 'مدفوعة')
                                <span class="text-success">{{ $invoice->Status }}</span>
                            @elseif ($invoice->Status === 'غير مدفوعة')
                                <span class="text-danger">{{ $invoice->Status }}</span>
                            @else
                                <span class="text-warning">{{ $invoice->Status }}</span>
                            @endif

                          </td>
                          <td>{{ $invoice->note }}</td>
                          <th>
                            <div class="buttons-container-v1">
                <a href="{{ route('invoices.edit',$invoice->id) }}" class="btn-modern btn-edit-v1">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width: 18px; height: 18px; margin-left: 8px;">
                        <path d="M20.71 7.04c.39-.39.39-1.04 0-1.41l-2.34-2.34c-.37-.39-1.02-.39-1.41 0l-1.84 1.83 3.75 3.75 1.84-1.83zM3 17.25V21h3.75L17.81 9.93l-3.75-3.75L3 17.25z"/>
                    </svg>
                </a>
            <button class="btn-modern btn-delete-v1" 
        data-effect="effect-newspaper" 
        data-toggle="modal" 
        data-target="#deleteModal"> <!-- تغيير هنا -->
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width: 18px; height: 18px; margin-left: 8px;">
        <path d="M19 7h-.01L19 11c0 5.5-2.5 8-8 8s-8-2.5-8-8V7h-.01C2.99 7 3 7 3 7h2V6c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2v1h2s.01 0 0 0zM9 8v9h2V8H9zm4 0v9h2V8h-2z"/>
    </svg>
  
</button>
            </div>
                          </th>
                        </tr>
                        @endforeach
                    
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
            <!--/div-->
  
            <!--div-->
           
            <!--/div-->
  
            <!--div-->
          
            <!--/div-->
  
            <!--div-->
          
        
          </div>
				</div>
{{-- start modal --}}
  @include('Dashboard.invoices.delete')
{{-- end modal --}}
    
				<!-- row closed -->
			</div>
			<!-- Container closed -->
		</div>
		<!-- main-content closed -->
@endsection

@section('js')
<!-- Internal Data tables -->
<script src="{{URL::asset('Dashboard/plugins/datatable/js/jquery.dataTables.min.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/datatable/js/dataTables.dataTables.min.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/datatable/js/dataTables.responsive.min.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/datatable/js/responsive.dataTables.min.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/datatable/js/jquery.dataTables.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/datatable/js/dataTables.bootstrap4.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/datatable/js/dataTables.buttons.min.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/datatable/js/buttons.bootstrap4.min.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/datatable/js/jszip.min.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/datatable/js/pdfmake.min.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/datatable/js/vfs_fonts.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/datatable/js/buttons.html5.min.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/datatable/js/buttons.print.min.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/datatable/js/buttons.colVis.min.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/datatable/js/dataTables.responsive.min.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/datatable/js/responsive.bootstrap4.min.js')}}"></script>
<!--Internal  Datatable js -->
{{-- <script>
    $(document).ready(function() {
        $('#example1').DataTable({
            responsive: true,
            autoWidth: false,
            scrollX: true,
            dom: 'Bfrtip',
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
        });
    });
</script> --}}
@endsection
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
<style>
  /* تنسيق زرار الاسترجاع */
.btn-modern {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 8px 12px;
    border: none;
    border-radius: 6px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease-in-out;
    position: relative;
    overflow: hidden;
}

.btn-restore-v1 {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    box-shadow: 0 2px 4px rgba(16, 185, 129, 0.2);
}

.btn-restore-v1:hover {
    background: linear-gradient(135deg, #059669 0%, #047857 100%);
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(16, 185, 129, 0.3);
    color: white;
    text-decoration: none;
}

.btn-restore-v1:active {
    transform: translateY(0);
    box-shadow: 0 2px 4px rgba(16, 185, 129, 0.2);
}

/* تأثير الانتقال عند التحويم */
.btn-restore-v1::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
}

.btn-restore-v1:hover::before {
    left: 100%;
}

/* تنسيق الأيقونة */
.btn-restore-v1 svg {
    transition: transform 0.2s ease-in-out;
}

.btn-restore-v1:hover svg {
    transform: rotate(180deg);
}

/* للدعم RTL */
.btn-restore-v1[dir="rtl"] svg,
[dir="rtl"] .btn-restore-v1 svg {
    margin-left: 0;
    margin-right: 8px;
}

/* حالات مختلفة للزرار */
.btn-restore-v1:disabled {
    background: #d1d5db;
    color: #9ca3af;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

.btn-restore-v1:disabled:hover {
    background: #d1d5db;
    transform: none;
    box-shadow: none;
}

/* متغيرات أخرى للألوان */
.btn-restore-v1.btn-warning {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    box-shadow: 0 2px 4px rgba(245, 158, 11, 0.2);
}

.btn-restore-v1.btn-warning:hover {
    background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
    box-shadow: 0 4px 8px rgba(245, 158, 11, 0.3);
}

.btn-restore-v1.btn-info {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    box-shadow: 0 2px 4px rgba(59, 130, 246, 0.2);
}

.btn-restore-v1.btn-info:hover {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    box-shadow: 0 4px 8px rgba(59, 130, 246, 0.3);
}

/* تنسيق للشاشات الصغيرة */
@media (max-width: 768px) {
    .btn-restore-v1 {
        padding: 6px 10px;
        font-size: 12px;
    }
    
    .btn-restore-v1 svg {
        width: 16px;
        height: 16px;
    }
}

/* تأثيرات إضافية */
.btn-restore-v1.btn-pulse {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% {
        box-shadow: 0 2px 4px rgba(16, 185, 129, 0.2);
    }
    50% {
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
    }
    100% {
        box-shadow: 0 2px 4px rgba(16, 185, 129, 0.2);
    }
}
  </style>
@endsection

@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto"style="color: #5D9CEC;">الفواتير </h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/  قائمة ارشيف الفواتير </span>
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
    <a href="{{ route('restore',$invoice->id) }}" class="btn-modern btn-restore-v1" title="استرجاع">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width: 18px; height: 18px; margin-left: 8px;">
        <path d="M4 12a8 8 0 0 1 8-8V2.5L16 6l-4 3.5V8a6 6 0 1 0 6 6h1.5a7.5 7.5 0 1 1-15.5-2z"/>
    </svg>
</a>
        
        {{-- إضافة data-invoice-id هنا --}}
        <button class="btn-modern btn-delete-v1" 
            data-effect="effect-newspaper" 
            data-toggle="modal" 
            data-target="#deleteModal"
            data-invoice-id="{{ $invoice->id }}"
            title="حذف نهائي">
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
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h6 class="modal-title" id="deleteModalLabel">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    حذف الفاتورة نهائياً
                </h6>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
                    <h5 class="text-danger">تحذير!</h5>
                    <p class="mb-3">هل أنت متأكد من أنك تريد حذف هذه الفاتورة نهائياً؟</p>
                    <div class="alert alert-warning">
                        <strong>تنبيه:</strong> هذا الإجراء لا يمكن التراجع عنه. ستتم إزالة الفاتورة من قاعدة البيانات نهائياً.
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-center">
                <form id="deleteForm" method="POST" action="" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-lg px-4">
                        <i class="fas fa-trash-alt mr-2"></i>
                        نعم، احذف نهائياً
                    </button>
                </form>
                <button type="button" class="btn btn-secondary btn-lg px-4" data-dismiss="modal">
                    <i class="fas fa-times mr-2"></i>
                    إلغاء
                </button>
            </div>
        </div>
    </div>
</div>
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

<script>
$(document).ready(function() {
    // معالجة حدث فتح مودال الحذف
    $('#deleteModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget); // الزر الذي فتح الـ modal
        var invoiceId = button.data('invoice-id'); // استخراج معرف الفاتورة
        
        // التأكد من وجود معرف الفاتورة
        if (!invoiceId) {
            console.error('معرف الفاتورة غير موجود');
            return;
        }
        
        // بناء رابط الحذف
        var action = "{{ route('delete_invoice', ':id') }}".replace(':id', invoiceId);
        
        // تحديث action الخاص بالنموذج
        $(this).find('#deleteForm').attr('action', action);
        
        // إظافة معرف الفاتورة للعرض (اختياري)
        console.log('سيتم حذف الفاتورة رقم: ' + invoiceId);
    });
    
    // تهيئة DataTable
    $('#example1').DataTable({
        responsive: true,
        autoWidth: false,
        scrollX: true,
        language: {
            url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/Arabic.json"
        },
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'copy',
                text: 'نسخ'
            },
            {
                extend: 'csv',
                text: 'CSV'
            },
            {
                extend: 'excel',
                text: 'Excel'
            },
            {
                extend: 'pdf',
                text: 'PDF'
            },
            {
                extend: 'print',
                text: 'طباعة'
            }
        ]
    });
});

// وظيفة إضافية للتأكد من الحذف
function confirmForceDelete(invoiceId) {
    if (confirm('هل أنت متأكد من حذف هذه الفاتورة نهائياً؟\nلا يمكن التراجع عن هذا الإجراء!')) {
        // إرسال نموذج الحذف
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = "{{ route('delete_invoice', ':id') }}".replace(':id', invoiceId);
        
        // إضافة CSRF token
        var csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        form.appendChild(csrfInput);
        
        // إضافة method DELETE
        var methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        form.appendChild(methodInput);
        
        // إضافة النموذج إلى الصفحة وإرساله
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

{{-- CSS إضافي للتحسينات --}}
<style>
.modal-header.bg-danger {
    border-bottom: 1px solid rgba(255,255,255,0.2);
}

.modal-content {
    border-radius: 15px;
    overflow: hidden;
}

.btn-modern[title]:hover::after {
    content: attr(title);
    position: absolute;
    bottom: 100%;
    left: 50%;
    transform: translateX(-50%);
    background: rgba(0,0,0,0.8);
    color: white;
    padding: 5px 8px;
    border-radius: 4px;
    font-size: 12px;
    white-space: nowrap;
    z-index: 1000;
}

.alert-warning {
    border-left: 4px solid #ffc107;
}

.fas {
    font-family: "Font Awesome 5 Free";
    font-weight: 900;
}
</style>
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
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

    /* تصميم زر إضافة فاتورة المحسن */
    .add-invoice-btn {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        border: none;
        padding: 14px 24px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 15px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        position: relative;
        overflow: hidden;
        min-height: 48px;
    }

    .add-invoice-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(45deg, transparent 30%, rgba(255,255,255,0.2) 50%, transparent 70%);
        transform: translateX(-100%);
        transition: transform 0.6s;
    }

    .add-invoice-btn:hover::before {
        transform: translateX(100%);
    }

    .add-invoice-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(40, 167, 69, 0.5);
        color: white;
        text-decoration: none;
    }

    .add-invoice-btn svg {
        margin-left: 8px;
        transition: transform 0.3s ease;
    }

    .add-invoice-btn:hover svg {
        transform: scale(1.1);
    }

    /* تحسين header الكارد */
    .card-header-enhanced {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-bottom: 2px solid #dee2e6;
        padding: 20px 25px;
        border-radius: 12px 12px 0 0;
    }

    .page-title {
        color: #495057;
        font-size: 24px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
    }

    .page-title svg {
        margin-left: 12px;
        color: #5D9CEC;
    }

    .header-actions {
        display: flex;
        align-items: center;
        gap: 15px;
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

    /* Responsive design */
    @media (max-width: 768px) {
        .card-header-enhanced {
            flex-direction: column-reverse;
            gap: 15px;
        }
        
        .header-actions {
            width: 100%;
            justify-content: center;
        }
        
        .page-title {
            font-size: 20px;
            text-align: center;
        }
    }
    .action-buttons {
    display: flex;
    gap: 8px;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px 14px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 500;
    font-size: 13px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border: none;
    cursor: pointer;
    position: relative;
    overflow: hidden;
    min-width: 42px;
    height: 42px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.btn-action::before {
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

.btn-action:hover::before {
    transform: translateX(100%);
}

/* زر العرض - أزرق */
.btn-view {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    color: white;
}

.btn-view:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(79, 172, 254, 0.5);
    color: white;
}

/* زر التعديل - بنفسجي */
.btn-edit {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.btn-edit:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
    color: white;
}

/* زر الحذف - أحمر */
.btn-delete {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
}

.btn-delete:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(245, 87, 108, 0.5);
    color: white;
}

/* أيقونات الأزرار */
.btn-action svg {
    width: 18px;
    height: 18px;
    transition: transform 0.3s ease;
}

.btn-action:hover svg {
    transform: scale(1.15);
}

/* Responsive */
@media (max-width: 768px) {
    .action-buttons {
        flex-direction: column;
        gap: 6px;
    }
    
    .btn-action {
        width: 100%;
        min-width: 100px;
    }
}
</style>
@endsection

@section('page-header')
<!-- breadcrumb -->
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto" style="color: #5D9CEC;">الفواتير </h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ قائمة الفواتير</span>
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
                <!-- Header محسن مع زر إضافة فاتورة -->
                <div class="card-header card-header-enhanced d-flex justify-content-between align-items-center">
                    <div class="header-actions">
                        <a href="{{ route('invoices.create') }}" class="add-invoice-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width: 20px; height: 20px;">
                                <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
                            </svg>
                            إضافة فاتورة جديدة
                        </a>
                    </div>
                    <h5 class="page-title">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width: 28px; height: 28px;">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6z"/>
                            <polyline points="14,2 14,8 20,8"/>
                            <line x1="16" y1="13" x2="8" y2="13"/>
                            <line x1="16" y1="17" x2="8" y2="17"/>
                            <polyline points="10,9 9,9 8,9"/>
                        </svg>
                        إدارة الفواتير
                    </h5>
                </div>

                <div class="card-body" style="padding: 25px;">
                    <!-- رسائل الأخطاء -->
                    @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>تنبيه!</strong> يرجى مراجعة الأخطاء التالية:
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    @endif

                    <!-- جدول الفواتير -->
                    <div class="table-responsive">
                        <table class="table text-md-nowrap" id="example1" style="width:100%">
                            <thead>
                                <tr>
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
                                    <td>{{ $invoice->invoice_number }}</td>
                                    <td>{{ $invoice->invoice_date }}</td>
                                    <td>{{ $invoice->Due_date }}</td>
                                    <td>{{ $invoice->product }}</td>
                                    <td>{{ $invoice->Section->name }}</td>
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
                                <td>
    <div class="action-buttons">
        <!-- زر عرض التفاصيل -->
        <a href="{{ route('invoice_details', $invoice->id) }}" 
           class="btn-action btn-view" 
           title="عرض التفاصيل">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
            </svg>
        </a>

        <!-- زر التعديل -->
        <a href="{{ route('invoices.edit', $invoice->id) }}" 
           class="btn-action btn-edit" 
           title="تعديل">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M20.71 7.04c.39-.39.39-1.04 0-1.41l-2.34-2.34c-.37-.39-1.02-.39-1.41 0l-1.84 1.83 3.75 3.75 1.84-1.83zM3 17.25V21h3.75L17.81 9.93l-3.75-3.75L3 17.25z"/>
            </svg>
        </a>

        <!-- زر الحذف -->
        <button class="btn-action btn-delete" 
                data-effect="effect-newspaper" 
                data-toggle="modal" 
                data-target="#deleteModal"
                data-invoice-id="{{ $invoice->id }}"
                title="حذف">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/>
            </svg>
        </button>
    </div>
</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal حذف الفاتورة -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="deleteModalLabel">حذف الفاتورة</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>هل أنت متأكد من أنك تريد حذف هذه الفاتورة؟</p>
            </div>
            <div class="modal-footer">
                <form id="deleteForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">نعم، احذف</button>
                </form>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">إلغاء</button>
            </div>
        </div>
    </div>
</div>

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
            var button = $(event.relatedTarget); // الزر الذي triggered the modal
            var invoiceId = button.data('invoice-id'); // استخراج معرف الفاتورة
            var action = "{{ route('invoices.destroy', ':id') }}".replace(':id', invoiceId);
            
            // تحديث نموذج الحذف
            $(this).find('#deleteForm').attr('action', action);
        });
        
        // تهيئة DataTable
        $('#example1').DataTable({
            responsive: true,
            autoWidth: false,
            scrollX: true,
            language: {
                url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/Arabic.json"
            }
        });
    });
</script>
@endsection
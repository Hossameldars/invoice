@extends('Dashboard.layouts.master')
@section('css')
<!---Internal  Prism css-->
<link href="{{URL::asset('assets/plugins/prism/prism.css')}}" rel="stylesheet">
<!---Internal Input tags css-->
<link href="{{URL::asset('assets/plugins/inputtags/inputtags.css')}}" rel="stylesheet">
<!--- Custom-scroll -->
<link href="{{URL::asset('assets/plugins/custom-scroll/jquery.mCustomScrollbar.css')}}" rel="stylesheet">
@endsection
<style>
    .btn-edit-v1 {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 12px;
        background-color: #007bff;
        color: white;
        border: none;
        border-radius: 4px;
        text-decoration: none;
        font-size: 14px;
        transition: background-color 0.3s ease;
    }

    .btn-edit-v1:hover {
        background-color: #0056b3;
        color: white;
        text-decoration: none;
    }

    .btn-edit-v1 svg {
        margin-right: 8px;
    }
</style>
<style>
      

        

        .btn-payment {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 15px 30px;
            background: linear-gradient(145deg, #28a745, #20c997);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            box-shadow: 0 8px 20px rgba(40, 167, 69, 0.3);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            min-width: 180px;
        }

        .btn-payment::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .btn-payment:hover::before {
            left: 100%;
        }

        .btn-payment:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(40, 167, 69, 0.4);
            background: linear-gradient(145deg, #20c997, #28a745);
        }

        .btn-payment:active {
            transform: translateY(-1px);
            box-shadow: 0 6px 15px rgba(40, 167, 69, 0.3);
        }

        .btn-payment svg {
            width: 20px;
            height: 20px;
            margin-left: 10px;
            transition: transform 0.3s ease;
        }

        .btn-payment:hover svg {
            transform: scale(1.1);
        }

        .btn-text {
            position: relative;
            z-index: 2;
        }

        /* زرار بديل بأيقونة بطاقة ائتمان */
        .btn-payment-card {
            background: linear-gradient(145deg, #007bff, #6610f2);
            box-shadow: 0 8px 20px rgba(0, 123, 255, 0.3);
        }

        .btn-payment-card:hover {
            background: linear-gradient(145deg, #6610f2, #007bff);
            box-shadow: 0 12px 30px rgba(0, 123, 255, 0.4);
        }

        /* زرار بديل بأيقونة محفظة */
        .btn-payment-wallet {
            background: linear-gradient(145deg, #fd7e14, #e83e8c);
            box-shadow: 0 8px 20px rgba(253, 126, 20, 0.3);
        }

        .btn-payment-wallet:hover {
            background: linear-gradient(145deg, #e83e8c, #fd7e14);
            box-shadow: 0 12px 30px rgba(253, 126, 20, 0.4);
        }

        .demo-section {
            margin: 30px 0;
        }

        h2 {
            color: #333;
            margin-bottom: 20px;
        }

        .code-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-top: 30px;
            text-align: right;
        }

        .code-section pre {
            margin: 0;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            color: #666;
            white-space: pre-wrap;
            direction: ltr;
            text-align: left;
        }
    </style>
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">قائمة الفواتير/</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">معلومات الفاتورة</span>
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

								<span class="sr-only">Toggle Dropdown</span>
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
				<!-- row opened -->
				<div class="row row-sm">
					<div class="col-lg-12 col-md-12">
						<div class="card" id="basic-alert">
							<div class="card-body">
								<div>
									<h6 class="card-title mb-1"></h6>
									<p class="text-muted card-sub-title"></p>
								</div>
								<div class="text-wrap">
									<div class="example">
										<div class="panel panel-primary tabs-style-1">
											<div class=" tab-menu-heading">
												<div class="tabs-menu1">
													<!-- Tabs -->
													<ul class="nav panel-tabs main-nav-line">
														<li class="nav-item"><a href="#tab1" class="nav-link active" data-toggle="tab">معلومات الفاتورة </a></li>
														<li class="nav-item"><a href="#tab2" class="nav-link" data-toggle="tab">حاله الفاتورة </a></li>
														<li class="nav-item"><a href="#tab3" class="nav-link" data-toggle="tab">المرفقات</a></li>
													</ul>
												</div>
											</div>
											<div class="panel-body tabs-menu-body main-content-body-right border-top-0 border">
												<div class="tab-content">
													<div class="tab-pane active" id="tab1">
																<p>رقم افاتورة  :  {{ $invoice->invoice_number }}</p>
                            <p>تاريخ الاصدار : {{ $invoice->invoice_date }}</p>
                            <p>تاريخ الاستحقاق : {{ $invoice->Due_date }}</p>
                            <p> المنتج :  {{ $invoice->product }}</p>
														    <p> القسم : {{ $invoice->Section->name }}</p>
                                    <p> مبلغ التحصيل : {{ $invoice->Amount_collection }}</p>
                                    <p>مبلغ العمولة : {{$invoice->Amount_Commission}}</p>
                                    <p> الخصم: {{ $invoice->Discount }}</p> 
                                    <p> نسبة الضريبة : {{ $invoice->Rate_Vat }}</p>
                                    <p> قيمةالضريبةالمضافة : {{ $invoice->Value_Vat }}</p>
                                    <p> اجمالي شامل الضريبة : {{ $invoice->Total }}</p>
                                    <p> الحاله : {{ $invoice->Status }}</p>
                                    <p> الملاحظات: {{ $invoice->note }}</p>
                                  
													</div>
													<div class="tab-pane" id="tab2">
                              
																	
																<p>رقم افاتورة  :  {{ $details->invoice_number }}</p>
                          
                            <p> المنتج :  {{ $details->product }}</p>
														    <p> القسم : {{ $invoice->Section->name }}</p>
                                
                                  
                                    <p> الحاله :   @if ($details->status_value === '1')
                                <span class="text-success">مدفوعة</span>
                            @elseif ($invoice->status_value === '2')
                                <span class="text-danger">غير مدفوعة</span>
                            @else
                                <span class="text-warning">مدفوع جزئيا</span>
                            @endif</p>
                                    <p> الملاحظات: {{ $details->note }}</p>
                                    <p>انشات بواسطة : {{ $details->user }}</p>
                                  <p> امكانية الدفع:<div class="demo-section">
          
            <a href="{{ route('invoices.show', $invoice->id) }}" class="btn-payment">
                <span class="btn-text">دفع الآن</span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M20 4H4c-1.11 0-1.99.89-1.99 2L2 18c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V6c0-1.11-.89-2-2-2zm0 14H4v-6h16v6zm0-10H4V6h16v2z"/>
                </svg>
            </a>
        </div></p>
          <p> امكانية الطباعة:<div class="demo-section">
          
            <a href="{{ route('print_invoice', $invoice->id) }}" class="btn-payment">
                <span class="btn-text"> اطبع</span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M20 4H4c-1.11 0-1.99.89-1.99 2L2 18c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V6c0-1.11-.89-2-2-2zm0 14H4v-6h16v6zm0-10H4V6h16v2z"/>
                </svg>
            </a>
        </div></p>
													</div>
                                  
											
                        	<div class="tab-pane" id="tab3">
                            @if (isset($attachment))
										
                          @include('Dashboard.invoices.attachment_index')
                          @else
                          <div class="tab-pane" id="tab3">
                            <p class="text-danger">لا يوجد مرفقات لهذه الفاتورة</p>
                                                                    @endif												
												</div>
											</div>
										</div>
									</div>
								
  <script type="html-dashlead/script">


</script></code></pre>
<div class="clipboard-icon" data-clipboard-target="#tabs"><i class="las la-clipboard"></i></div>
</figure>
<!-- End Prism Precode -->
								</div>
							</div>
						</div>
					</div>
{{-- 
				
					<!-- /div -->

				
					<!-- /div -->

				
					</div>
				
          {{-- model --}}
        <!-- Modal الحذف -->
        @if (isset($attachment))
          <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="deleteModalLabel">حذف PDF</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>هل أنت متأكد من أنك تريد حذف هذا الملف؟</p>
            </div>
            <div class="modal-footer">
                <form id="deleteForm" method="POST" action="{{ route('deleteFile', ['id' => $attachment->id, 'name' => $attachment->file_name]) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">نعم، احذف</button>
                </form>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">إلغاء</button>
            </div>
        </div>
    </div>
</div>
        @endif

  
				<!-- /row -->
			</div>
			<!-- Container closed -->
		</div>
		<!-- main-content closed -->
@endsection
@section('js')
<!--Internal  Datepicker js -->
<script src="{{URL::asset('assets/plugins/jquery-ui/ui/widgets/datepicker.js')}}"></script>
<!-- Internal Select2 js-->
<script src="{{URL::asset('assets/plugins/select2/js/select2.min.js')}}"></script>
<!-- Internal Jquery.mCustomScrollbar js-->
<script src="{{URL::asset('assets/plugins/custom-scroll/jquery.mCustomScrollbar.concat.min.js')}}"></script>
<!-- Internal Input tags js-->
<script src="{{URL::asset('assets/plugins/inputtags/inputtags.js')}}"></script>
<!--- Tabs JS-->
<script src="{{URL::asset('assets/plugins/tabs/jquery.multipurpose_tabcontent.js')}}"></script>
<script src="{{URL::asset('assets/js/tabs.js')}}"></script>
<!--Internal  Clipboard js-->
<script src="{{URL::asset('assets/plugins/clipboard/clipboard.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/clipboard/clipboard.js')}}"></script>
<!-- Internal Prism js-->
<script src="{{URL::asset('assets/plugins/prism/prism.js')}}"></script>
@endsection
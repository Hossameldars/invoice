@extends('Dashboard.layouts.master')
@section('css')
<!--- Internal Select2 css-->
<link href="{{URL::asset('Dashboard/plugins/select2/css/select2.min.css')}}" rel="stylesheet">
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto"></h4><span class="text-muted mt-1 tx-13 mr-2 mb-0"></span>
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
								
							</div>
						</div>
					</div>
				</div>
				<!-- breadcrumb -->
@endsection
@section('content')
				<!-- row -->
				<div class="row">
				
			
				</div>
        <div>    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
  </div>
				<!-- /row -->

				<!-- row -->
				<div class="row">
				
				</div>
				<!-- /row -->

				<!-- row -->
				<div class="row">
			
				</div>
				<!-- /row -->

				<!-- row -->
				<div class="row">
			
				</div>
				<!-- /row -->

				<!-- row -->
        <form action="{{route('products.update',$product->id)}}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')
				<div class="row">
			
					<div class="col-lg-12 col-md-12">
						<div class="card">
							<div class="card-body">
								<div class="main-content-label mg-b-5">
								
								</div>
								
								<div class="row">
									<div class="col-md-10 col-lg-8 col-xl-6 mx-auto d-block">
										<div class="card card-body pd-20 pd-md-40 border shadow-none">
											<h5 class="card-title mg-b-20">تعديل المنتج </h5>
											<div class="form-group">


												<label class="main-content-label tx-11 tx-medium tx-gray-600">اسم المنتج</label> <input class="form-control"  name="name" type="text" value="{{$product->name}}">
											</div>
                  <div class="form-group">
												<div class="row row-sm">
													<div class="col-sm-9">
														<label class="main-content-label tx-11 tx-medium tx-gray-600">القسم </label>
														<div class="row row-sm">
															<div class="col-sm-7">
																<select class="form-control select2-no-search"name="section_id" >
																	<option label="{{ $product->section->name }}">
                                  
                                    {{ $product->section->name }}
																	</option>
                                  @foreach ($sections as $sepc)
																	<option value="{{ $sepc->id}}">
                                    {{ $sepc->name }}
																	</option>
																@endforeach
																</select>
															</div>
														
														</div>
													</div>
												
												</div>
                       <div class="form-group">
                      <label class="main-content-label tx-11 tx-medium tx-gray-600">الوصف</label> 
                        <textarea class="form-control" aria-label="With textarea" name="description"  >{{ $product->description }}</textarea>
                            @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
                          </div>
                      
                  
                  
											{{-- <div class="form-group">
												<label class="main-content-label tx-11 tx-medium tx-gray-600">Card Number</label>
												<div class="pos-relative">
													<input class="form-control pd-r-80" required="" type="text">
													<div class="d-flex pos-absolute t-5 r-10"><img alt="" class="wd-30 mg-r-5" src="{{URL::asset('Dashboard/img/visa.png')}}"> <img alt="" class="wd-30" src="{{URL::asset('Dashboard/img/mastercard.png')}}"></div>
												</div>
											</div> --}}
											
                    <br>
											<button class="btn btn-main-primary btn-block">تعديل</button>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
      
				</div>
      </form>
				<!-- /row -->
			</div>
			<!-- Container closed -->
		</div>
		<!-- main-content closed -->
@endsection
@section('js')
<!--Internal  Select2 js -->
<script src="{{URL::asset('Dashboard/plugins/select2/js/select2.min.js')}}"></script>
<!-- Form-layouts js -->
<script src="{{URL::asset('Dashboard/js/form-layouts.js')}}"></script>
@endsection
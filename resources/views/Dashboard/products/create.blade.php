<div class="modal" id="modaldemo8">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content modal-content-demo">
            <div class="modal-header">
                <h6 class="modal-title">اضافه منتج</h6>
                <button aria-label="Close" class="close" data-dismiss="modal" type="button">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('products.store') }}" method="post">
                    {{ csrf_field() }}
                    
                    <!-- اسم المنتج -->
                    <div class="form-group">
                        <div class="row row-sm">
                            <div class="col-sm-12">
                                <label class="main-content-label tx-11 tx-medium tx-gray-600">اسم المنتج</label>
                                <input type="text" class="form-control" id="name" name="name">
                            </div>
                        </div>
                    </div>

                    <!-- اختر قسم -->
                    <div class="form-group">
                        <div class="row row-sm">
                            <div class="col-sm-12">
                                <label class="main-content-label tx-11 tx-medium tx-gray-600">اسم القسم</label>
                                <select class="form-control select2-no-search" name="section_id">
                                    <option label="اختر قسم">اختر القسم</option>
                                    @foreach ($sections as $section)
                                        <option value="{{ $section->id }}">
                                            {{ $section->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- الملاحظات -->
                    <div class="form-group">
                        <div class="row row-sm">
                            <div class="col-sm-12">
                                <label class="main-content-label tx-11 tx-medium tx-gray-600">الملاحظات</label>
                                <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn ripple btn-primary" type="submit">اضافة</button>
                        <button class="btn ripple btn-secondary" data-dismiss="modal" type="button">اغلاق</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
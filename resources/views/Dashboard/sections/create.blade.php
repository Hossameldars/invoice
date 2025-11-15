<div class="modal" id="modaldemo8">
			<div class="modal-dialog modal-dialog-centered" role="document">
				<div class="modal-content modal-content-demo">
					<div class="modal-header">
						<h6 class="modal-title">اضافه قسم</h6><button aria-label="Close" class="close" data-dismiss="modal" type="button"><span aria-hidden="true">&times;</span></button>
					</div>
					<div class="modal-body">
						<form action="{{ route('sections.store') }}" method="post">
                            {{ csrf_field() }}
          <div class="form-group">
          <label for="exampleInputEmail1">اسم القسم</label>
          <input type="text" class="form-control" id="name" name="name" >
					</div>
          <div class="form-group">
          <label for="exampleInputEmail1">الملاحظات</label>
          <textarea class="form-control" id="description" name="description" rows="3"></textarea>
					</div>
          <div class="modal-footer">
						<button class="btn ripple btn-primary" type="submit">اضافة</button>
						<button class="btn ripple btn-secondary" data-dismiss="modal" type="button">اغلاق</button>
					</div>
            </form>
					
				</div>
			</div>
		</div>
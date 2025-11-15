<style>
    /* تصميم الأزرار المحسّن */
    .action-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .btn-modern {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 13px;
        text-decoration: none;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        position: relative;
        overflow: hidden;
    }

    .btn-modern::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s;
    }

    .btn-modern:hover::before {
        left: 100%;
    }

    .btn-modern:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        text-decoration: none;
    }

    .btn-modern:active {
        transform: translateY(0);
    }

    .btn-modern i {
        font-size: 14px;
    }

    /* زر العرض - أخضر */
    .btn-view-modern {
        background: linear-gradient(135deg, #28a745, #20c997);
        color: white;
    }

    .btn-view-modern:hover {
        background: linear-gradient(135deg, #20c997, #28a745);
        color: white;
    }

    /* زر التحميل - أزرق */
    .btn-download-modern {
        background: linear-gradient(135deg, #007bff, #0056b3);
        color: white;
    }

    .btn-download-modern:hover {
        background: linear-gradient(135deg, #0056b3, #007bff);
        color: white;
    }

    /* زر الحذف - أحمر */
    .btn-delete-modern {
        background: linear-gradient(135deg, #dc3545, #c82333);
        color: white;
    }

    .btn-delete-modern:hover {
        background: linear-gradient(135deg, #c82333, #dc3545);
        color: white;
    }

    /* تحسين شكل الجدول */
    .table-modern {
        background: white;
        border-radius: 10px;
        overflow: hidden;
    }

    .table-modern thead th {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        font-weight: 600;
        text-align: center;
        padding: 15px;
        border: none;
    }

    .table-modern tbody td {
        text-align: center;
        vertical-align: middle;
        padding: 15px;
        border-bottom: 1px solid #f0f0f0;
    }

    .table-modern tbody tr:hover {
        background: #f8f9fa;
    }

    /* تحسين شكل الكارد */
    .card-modern {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    }

    .card-header-modern {
        background: white;
        border-bottom: 2px solid #f0f0f0;
        padding: 20px;
    }

    /* أيقونة متحركة */
    .btn-modern:hover i {
        animation: iconBounce 0.5s ease;
    }

    @keyframes iconBounce {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.2); }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .action-buttons {
            flex-direction: column;
        }

        .btn-modern {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="row">
    <div class="row row-sm">
        <div class="col-xl-12">
            <div class="card card-modern">
                <div class="card-header card-header-modern pb-0">
                    <div class="d-flex justify-content-between">
                        <div class="col-md-10 d-flex justify-content-end"></div>
                    </div>

                    @if (session()->has('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                    @endif
                </div>
                <br>

                <div>
                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table text-md-nowrap table-modern" id="example1" style="width:100%">
                            <thead>
                                <tr>
                                    <th class="wd-25p border-bottom-0">اسم الملف</th>
                                    <th class="wd-25p border-bottom-0">رقم الفاتورة</th>
                                    <th class="wd-25p border-bottom-0">تم الاضافة بواسطة</th>
                                    <th class="wd-25p border-bottom-0">العمليات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <i class="fas fa-file-pdf text-danger"></i>
                                        <strong>{{ $attachment->file_name }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge badge-primary" style="font-size: 13px; padding: 8px 12px;">
                                            {{ $attachment->invoice_number }}
                                        </span>
                                    </td>
                                    <td>
                                        <i class="fas fa-user text-primary"></i>
                                        {{ $attachment->Created_by }}
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            {{-- زر العرض --}}
                                            <a href="{{ route('view_att', ['id' => $attachment->id, 'name' => $attachment->file_name]) }}" 
                                               target="_blank" 
                                               class="btn-modern btn-view-modern"
                                               title="عرض الملف">
                                                <i class="fas fa-eye"></i>
                                                <span>عرض</span>
                                            </a>

                                            {{-- زر التحميل --}}
                                            <a href="{{ route('download', ['id' => $attachment->id, 'name' => $attachment->file_name]) }}" 
                                               class="btn-modern btn-download-modern"
                                               title="تحميل الملف">
                                                <i class="fas fa-download"></i>
                                                <span>تحميل</span>
                                            </a>

                                            {{-- زر الحذف --}}
                                            <a href="#" 
                                               data-effect="effect-newspaper" 
                                               data-toggle="modal" 
                                               data-target="#deleteModal"
                                               data-file-id="{{ $attachment->id }}"
                                               data-file-name="{{ $attachment->file_name }}"
                                               class="btn-modern btn-delete-modern"
                                               title="حذف الملف">
                                                <i class="fas fa-trash-alt"></i>
                                                <span>حذف</span>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
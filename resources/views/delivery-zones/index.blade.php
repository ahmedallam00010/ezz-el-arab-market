@extends('layouts.admin')
@section('title','مناطق التوصيل')
@section('content')
<div class="container-fluid py-3">
    <div class="card border-0 shadow-sm p-4">
        <h2 class="mb-3">إدارة أقسام ومناطق التوصيل</h2>
        <p class="text-muted">أضف البلد/القسم الرئيسي أولاً، ثم أضف المناطق التابعة له وحدد رسوم كل منطقة.</p>
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="border rounded-3 p-3 h-100">
                    <h5 class="fw-bold">إضافة قسم رئيسي</h5>
                    <form method="POST" action="{{ route('delivery-zones.store') }}" class="vstack gap-3">
                        @csrf
                        <input type="hidden" name="type" value="group">
                        <label class="form-label">اسم البلد / القسم</label>
                        <input class="form-control" name="name" placeholder="مثال: طنطا" required>
                        <button class="btn btn-success">إضافة القسم</button>
                    </form>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="border rounded-3 p-3 h-100">
                    <h5 class="fw-bold">إضافة منطقة داخل قسم</h5>
                    <form method="POST" action="{{ route('delivery-zones.store') }}" class="row g-3">
                        @csrf
                        <input type="hidden" name="type" value="zone">
                        <div class="col-md-6"><label class="form-label">القسم الرئيسي</label>
                            <select class="form-select" name="parent_id" required>
                                <option value="">اختر القسم</option>
                                @foreach($groups as $group)<option value="{{ $group->id }}">{{ $group->name }}</option>@endforeach
                            </select>
                        </div>
                        <div class="col-md-6"><label class="form-label">اسم المنطقة</label><input class="form-control" name="name" required></div>
                        <div class="col-md-6"><label class="form-label">رسوم التوصيل (جنيه)</label><input class="form-control" type="number" min="0" step="0.01" name="delivery_fee" required></div>
                        <div class="col-md-6 d-flex align-items-end"><button class="btn btn-success">إضافة المنطقة</button></div>
                    </form>
                </div>
            </div>
        </div>

        <hr class="my-4">
        @forelse($groups as $group)
            <section class="border rounded-3 mb-3 overflow-hidden">
                <div class="d-flex justify-content-between align-items-center bg-light p-3">
                    <h5 class="mb-0 fw-bold">📍 {{ $group->name }}</h5>
                    <span class="badge text-bg-secondary">{{ $group->children->count() }} منطقة</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr><th>المنطقة</th><th>رسوم التوصيل</th><th>الحالة</th><th>حفظ</th><th>حذف</th></tr></thead>
                        <tbody>
                        @forelse($group->children as $zone)
                            <tr>
                                <td colspan="5">
                                    <form method="POST" action="{{ route('delivery-zones.update',$zone) }}" class="row g-2 align-items-center">
                                        @csrf @method('PUT')
                                        <div class="col-md-2"><select class="form-select" name="parent_id" required>@foreach($groups as $parent)<option value="{{ $parent->id }}" {{ $zone->parent_id==$parent->id?'selected':'' }}>{{ $parent->name }}</option>@endforeach</select></div>
                                        <div class="col-md-3"><input class="form-control" name="name" value="{{ $zone->name }}" required></div>
                                        <div class="col-md-2"><input class="form-control" type="number" min="0" step="0.01" name="delivery_fee" value="{{ $zone->delivery_fee }}" required></div>
                                        <div class="col-md-2"><label class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $zone->is_active?'checked':'' }}> نشطة</label></div>
                                        <div class="col-md-1"><button class="btn btn-primary btn-sm">حفظ</button></div>
                                        <div class="col-md-2">
                                            <button form="delete-zone-{{ $zone->id }}" class="btn btn-outline-danger btn-sm">حذف</button>
                                        </div>
                                    </form>
                                    <form id="delete-zone-{{ $zone->id }}" method="POST" action="{{ route('delivery-zones.destroy',$zone) }}" onsubmit="return confirm('حذف المنطقة؟')">@csrf @method('DELETE')</form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-3">لا توجد مناطق تابعة لهذا القسم.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        @empty
            <div class="alert alert-info">لا توجد أقسام توصيل بعد. ابدأ بإضافة قسم رئيسي.</div>
        @endforelse
    </div>
</div>
@endsection

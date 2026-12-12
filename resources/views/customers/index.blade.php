@extends('layouts.admin')
@section('title','إدارة العملاء')
@section('content')
<div class="page-heading">
    <div><h1>إدارة العملاء</h1><div class="text-secondary small mt-1">إضافة العملاء ومراجعة حساباتهم وإدارة حالتهم.</div></div>
    <a class="btn btn-outline-success" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i> لوحة التحكم</a>
</div>
@if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<div id="customerAjaxNotice" class="alert d-none" role="status"></div>
<div class="row g-3">
    <div class="col-12 col-xl-4">
        <div class="card p-3 p-md-4 h-100">
            <h2 class="h5 fw-bold text-success mb-3"><i class="bi bi-person-plus"></i> إضافة عميل</h2>
            <form method="POST" action="{{ route('customers.store') }}" class="row g-2">@csrf
                <div class="col-12"><label class="form-label">اسم العميل *</label><input class="form-control" name="name" required maxlength="255" value="{{ old('name') }}"></div>
                <div class="col-12"><label class="form-label">رقم الهاتف</label><input class="form-control" name="phone" maxlength="20" value="{{ old('phone') }}"></div>
                <div class="col-12"><label class="form-label">البريد الإلكتروني</label><input class="form-control" type="email" name="email" value="{{ old('email') }}"></div>
                <div class="col-12"><label class="form-label">الرصيد الافتتاحي</label><input class="form-control" type="number" min="0" step=".01" name="opening_balance" value="{{ old('opening_balance',0) }}"></div>
                <div class="col-12"><label class="form-label">العنوان</label><input class="form-control" name="address" value="{{ old('address') }}"></div>
                <div class="col-12"><button class="btn btn-success w-100"><i class="bi bi-check2-circle"></i> حفظ العميل</button></div>
            </form>
        </div>
    </div>
    <div class="col-12 col-xl-8">
        <div class="card p-3 p-md-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3"><h2 class="h5 fw-bold mb-0">قائمة العملاء</h2><span class="badge text-bg-light">{{ $customers->total() }} عميل</span></div>
            <form method="GET" action="{{ route('customers.index') }}" class="row g-2 mb-3">
                <div class="col"><input class="form-control" name="search" value="{{ request('search') }}" placeholder="ابحث بالاسم أو الهاتف"></div>
                <div class="col-auto"><button class="btn btn-primary"><i class="bi bi-search"></i> بحث</button></div>
                @if(request('search'))<div class="col-auto"><a class="btn btn-outline-secondary" href="{{ route('customers.index') }}">مسح</a></div>@endif
            </form>
            <div class="table-responsive"><table class="table table-hover align-middle">
                <thead><tr><th>العميل</th><th>الهاتف</th><th>المبيعات</th><th>المدفوع</th><th>الرصيد الافتتاحي</th><th>الحالة</th><th>الإجراءات</th></tr></thead>
                <tbody id="customersTableBody">
                @forelse($customers as $c)
                    <tr data-customer-row="{{ $c->id }}">
                        <td class="fw-semibold">{{ $c->name }}</td><td dir="ltr" class="text-end">{{ $c->phone ?: '—' }}</td>
                        <td>{{ number_format($c->sales_total ?? 0,2) }} ج.م</td><td>{{ number_format($c->paid_total ?? 0,2) }} ج.م</td><td>{{ number_format($c->opening_balance,2) }} ج.م</td>
                        <td><span class="badge {{ $c->is_active?'text-bg-success':'text-bg-secondary' }}">{{ $c->is_active?'نشط':'معطل' }}</span></td>
                        <td><div class="d-flex flex-wrap gap-1">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('customers.show',$c) }}"><i class="bi bi-person-vcard"></i> الحساب</a>
                            <form method="POST" action="{{ route('customers.toggle',$c) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-warning" type="submit">{{ $c->is_active?'تعطيل':'تفعيل' }}</button></form>
                            <button type="button" class="btn btn-sm btn-outline-danger" data-customer-delete data-url="{{ route('customers.destroy',$c) }}" data-name="{{ $c->name }}"><i class="bi bi-trash"></i> حذف / أرشفة</button>
                        </div></td>
                    </tr>
                @empty
                    <tr id="customersEmptyRow"><td colspan="7" class="text-center text-secondary py-4">لا يوجد عملاء مطابقون للبحث.</td></tr>
                @endforelse
                </tbody>
            </table></div>
            <div class="mt-3">{{ $customers->links() }}</div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
document.addEventListener('click', async function(event){
    const button=event.target.closest('[data-customer-delete]');
    if(!button) return;
    const name=button.dataset.name || 'هذا العميل';
    if(!window.confirm('هل تريد حذف أو أرشفة '+name+'؟ إذا كان لديه فواتير أو مدفوعات أو رصيد افتتاحي فسيتم أرشفته للحفاظ على السجلات المالية.')) return;
    button.disabled=true;
    const notice=document.getElementById('customerAjaxNotice');
    try{
        const response=await fetch(button.dataset.url,{method:'DELETE',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content,'X-Requested-With':'XMLHttpRequest','Accept':'application/json'},credentials:'same-origin'});
        const data=await response.json();
        if(!response.ok) throw new Error(data.message || 'تعذر تنفيذ العملية.');
        const row=document.querySelector('[data-customer-row="'+data.id+'"]');
        if(data.status==='deleted') row?.remove();
        else if(row){row.querySelector('td:nth-child(6)').innerHTML='<span class="badge text-bg-secondary">معطل (مؤرشف)</span>';row.querySelector('[data-customer-delete]')?.remove();}
        if(!document.querySelector('[data-customer-row]')) document.getElementById('customersTableBody').innerHTML='<tr><td colspan="7" class="text-center text-secondary py-4">لا يوجد عملاء في هذه الصفحة.</td></tr>';
        notice.className='alert alert-success';notice.textContent=data.message;notice.classList.remove('d-none');
    }catch(error){notice.className='alert alert-danger';notice.textContent=error.message;notice.classList.remove('d-none');}
    finally{button.disabled=false;}
});
</script>
@endpush

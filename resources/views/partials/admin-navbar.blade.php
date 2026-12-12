<nav class="navbar navbar-expand-xl market-navbar">
    <div class="container-fluid px-3 px-lg-4">
        <a class="navbar-brand" href="{{ route('dashboard') }}">عز العرب ماركت</a>
        <a class="btn btn-outline-light btn-sm ms-2" href="{{ route('store.home') }}" target="_blank">واجهة الزبائن</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#marketAdminNav" aria-controls="marketAdminNav" aria-expanded="false" aria-label="فتح القائمة"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="marketAdminNav">
            <ul class="navbar-nav me-auto mb-2 mb-xl-0">
                @foreach([
                    ['dashboard','لوحة التحكم'],['sales.create','نقطة البيع'],['sales.index','سجل المبيعات'],['products.index','المنتجات'],['categories.index','التصنيفات'],['delivery-zones.index','مناطق التوصيل'],['stock-movements.index','المخزون'],['customer-returns.index','مرتجعات الزبائن'],['purchases.index','المشتريات'],['purchase-returns.index','مرتجعات المشتريات'],['suppliers.index','الموردون'],['customers.index','العملاء'],['expenses.index','المصروفات'],['reports.index','التقارير'],['settings.edit','الإعدادات']
                ] as [$routeName,$label])
                    @if(Route::has($routeName))
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs($routeName) ? 'active' : '' }}" href="{{ route($routeName) }}">{{ $label }}</a></li>
                    @endif
                @endforeach
                @if(auth()->user()->canManageAppearance())<li class="nav-item"><a class="nav-link {{ request()->routeIs('appearance.*') ? 'active' : '' }}" href="{{ route('appearance.edit') }}">مظهر المتجر</a></li>@endif
            </ul>
            <div class="d-flex align-items-center gap-2 mt-2 mt-xl-0">
                <a class="btn btn-outline-light btn-sm" href="{{ route('dashboard') }}">الرئيسية</a>
                <button type="button" class="btn btn-light btn-sm text-success" onclick="if (history.length > 1) history.back(); else location.href='{{ route('dashboard') }}'">رجوع</button>
                @auth
                    <form method="POST" action="{{ route('logout') }}" class="m-0">@csrf<button class="btn btn-warning btn-sm" type="submit">خروج</button></form>
                @endauth
            </div>
        </div>
    </div>
</nav>
<div class="container-fluid px-3 px-lg-4 mb-3">
    @if(session('success'))<div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></button></div>@endif
    @if(session('error'))<div class="alert alert-danger alert-dismissible fade show" role="alert">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></button></div>@endif
    @if($errors->any())<div class="alert alert-danger"><strong>راجع البيانات التالية:</strong><ul class="mb-0 mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
</div>

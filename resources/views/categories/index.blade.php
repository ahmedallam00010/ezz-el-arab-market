@extends('layouts.admin')

@section('title', 'إدارة التصنيفات | عز العرب ماركت')

@push('styles')
<style>
        * {
            box-sizing: border-box;
            font-family: Tahoma, Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f4f6f8;
            color: #333;
        }

        header {
            background: #198754;
            color: white;
            padding: 20px 30px;
        }

        header h1 {
            margin: 0;
            font-size: 22px;
        }

        main {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
        }

        h2 {
            margin-top: 0;
            color: #198754;
            font-size: 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 14px;
        }

        button {
            border: 0;
            padding: 10px 16px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .primary {
            background: #198754;
            color: white;
        }

        .edit {
            background: #0d6efd;
            color: white;
        }

        .toggle {
            background: #ffc107;
            color: #333;
        }

        .delete {
            background: #dc3545;
            color: white;
        }

        .message {
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .success {
            background: #d1e7dd;
            color: #0f5132;
        }

        .error {
            background: #f8d7da;
            color: #842029;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #eee;
            text-align: right;
            vertical-align: middle;
        }

        th {
            background: #f8f9fa;
        }

        .actions {
            display: flex;
            gap: 7px;
            flex-wrap: wrap;
        }

        .status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
        }

        .active {
            background: #d1e7dd;
            color: #0f5132;
        }

        .inactive {
            background: #f8d7da;
            color: #842029;
        }

        .pagination {
            margin-top: 20px;
        }

        .field-error {
            color: #dc3545;
            font-size: 13px;
            margin-top: 5px;
        }

        @media (max-width: 600px) {
            main {
                padding: 0 12px;
            }

            .panel {
                padding: 17px;
            }
        }
    </style>
@endpush

@section('content')
<div class="container-fluid py-3">
<header>
    <h1>عز العرب ماركت | إدارة التصنيفات</h1>
</header>

<main>

    @if (session('success'))
        <div class="message success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="message error">
            {{ session('error') }}
        </div>
    @endif

    <section class="panel">
        <h2>إضافة تصنيف جديد</h2>

        <form action="{{ route('categories.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-grid">
                <div>
                    <label for="name">اسم التصنيف</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="مثال: المشروبات"
                        required
                    >

                    @error('name')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label for="sort_order">ترتيب التصنيف</label>
                    <input
                        type="number"
                        id="sort_order"
                        name="sort_order"
                        min="0"
                        value="{{ old('sort_order', 0) }}"
                    >

                    @error('sort_order')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label for="discount_percentage">خصم القسم (%)</label><input type="number" id="discount_percentage" name="discount_percentage" min="0" max="100" step="0.01" value="0">
                </div>
                <div>
                    <label for="image">صورة التصنيف</label>
                    <input type="file" id="image" name="image" accept="image/png,image/jpeg,image/webp">
                    <small>اختياري - JPG أو PNG أو WEBP، بحد أقصى 2 ميجابايت</small>
                    @error('image')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label for="description">الوصف</label>
                    <input
                        type="text"
                        id="description"
                        name="description"
                        value="{{ old('description') }}"
                        placeholder="وصف اختياري"
                    >

                    @error('description')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <br>
            <button type="submit" class="primary">إضافة التصنيف</button>
        </form>
    </section>

    <section class="panel">
        <h2>التصنيفات الحالية</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الصورة</th>
                        <th>اسم التصنيف</th>
                        <th>الوصف</th>
                        <th>عدد المنتجات</th>
                        <th>الترتيب</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>{{ $category->id }}</td>

                            <td>
                                @if($category->image)
                                    <img src="{{ asset('media/' . $category->image) }}" alt="{{ $category->name }}" style="width:65px;height:65px;object-fit:cover;border-radius:8px">
                                @else
                                    <span style="color:#888">بدون صورة</span>
                                @endif
                            </td>

                            <td>
                                <form
                                    id="update-{{ $category->id }}"
                                    action="{{ route('categories.update', $category) }}"
                                    method="POST"
                                    enctype="multipart/form-data"
                                >
                                    @csrf
                                    @method('PUT')

                                    <input
                                        type="text"
                                        name="name"
                                        value="{{ $category->name }}"
                                        required
                                    >

                                    <input
                                        type="text"
                                        name="description"
                                        value="{{ $category->description }}"
                                        placeholder="الوصف"
                                        style="margin-top:7px"
                                    >

                                    <label style="margin-top:8px">تغيير صورة التصنيف</label>
                                    <input type="file" name="image" accept="image/png,image/jpeg,image/webp">
                                    <input type="number" name="discount_percentage" min="0" max="100" step="0.01" value="{{ $category->discount_percentage }}" placeholder="نسبة الخصم %" style="margin-top:7px">
                                    <input
                                        type="number"
                                        name="sort_order"
                                        min="0"
                                        value="{{ $category->sort_order }}"
                                        style="margin-top:7px"
                                    >
                                </form>
                            </td>

                            <td>{{ $category->description ?: '—' }}</td>

                            <td>{{ $category->products_count }}</td>

                            <td>{{ $category->sort_order }}</td>

                            <td>
                                @if ($category->is_active)
                                    <span class="status active">نشط</span>
                                @else
                                    <span class="status inactive">متوقف</span>
                                @endif
                            </td>

                            <td>
                                <div class="actions">
                                    <button
                                        type="submit"
                                        form="update-{{ $category->id }}"
                                        class="edit"
                                    >
                                        حفظ التعديل
                                    </button>

                                    <form
                                        action="{{ route('categories.toggle', $category) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="toggle">
                                            {{ $category->is_active ? 'إيقاف' : 'تفعيل' }}
                                        </button>
                                    </form>

                                    <form
                                        action="{{ route('categories.destroy', $category) }}"
                                        method="POST"
                                        onsubmit="return confirm('هل أنت متأكد من حذف هذا التصنيف؟')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="delete">
                                            حذف
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align:center">
                                لا توجد تصنيفات حتى الآن.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $categories->links() }}
        </div>
    </section>

</main>
</div>
@endsection

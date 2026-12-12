@extends('layouts.admin')

@section('title', 'فاتورة شراء جديدة')

@section('content')
<div class="container-fluid py-3">
<div style="max-width: 1100px; margin: auto; background: white; padding: 25px; border-radius: 10px;">

    <h2>إنشاء فاتورة شراء جديدة</h2>

    <a href="{{ route('purchases.index') }}"
       style="display: inline-block; padding: 10px 15px; background: #6c757d; color: white; text-decoration: none; border-radius: 6px; margin-bottom: 20px;">
        العودة للمشتريات
    </a>

    <form action="{{ route('purchases.store') }}" method="POST">
        @csrf
        <div style="margin-bottom: 20px;">
            <label>المورد:</label>
            <select name="supplier_id" style="padding: 10px; width: 300px;">
                <option value="">بدون تحديد مورد (اختياري)</option>

                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}">
                        {{ $supplier->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 20px;">
            <label>رقم الفاتورة (تلقائي):</label>
            <input type="text" value="{{ $invoiceNumber }}" readonly
                   style="padding: 10px; width: 280px; background:#f1f5f9; font-weight:bold;">
            <small style="display:block;color:#64748b;margin-top:5px">الموقع بيحدد الرقم التالي تلقائيًا، ومش محتاج تكتبه أو تختاره.</small>
        </div>

        <div style="margin-bottom: 20px;">
            <label>تاريخ الشراء:</label>
            <input type="datetime-local" name="purchased_at"
                   value="{{ now()->format('Y-m-d\TH:i') }}"
                   style="padding: 10px;">
        </div>

    <hr style="margin: 25px 0;">

    <h3>أصناف الفاتورة</h3>

    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(125px,1fr));gap:12px;margin:15px 0 22px">
        <button type="button" class="category-filter active" data-category="all" style="border:2px solid #198754;background:#e8f5ee;border-radius:10px;padding:10px">
            <span style="display:block;font-size:28px">🛒</span>كل التصنيفات
        </button>
        @foreach($categories as $category)
            <button type="button" class="category-filter" data-category="{{ $category->id }}" style="border:1px solid #ddd;background:#fff;border-radius:10px;padding:8px">
                @if($category->image)
                    <img src="{{ asset('media/' . $category->image) }}" alt="{{ $category->name }}" style="width:100%;height:75px;object-fit:cover;border-radius:7px;display:block;margin-bottom:7px">
                @else
                    <span style="display:block;font-size:28px;margin-bottom:7px">📦</span>
                @endif
                <span>{{ $category->name }}</span>
            </button>
        @endforeach
    </div>

<script>
    const productsVariants = {{ Js::from(
        $products->mapWithKeys(function ($product) {
            return [
                $product->id => $product->variants->map(function ($variant) {
                    return [
                        'id' => $variant->id,
                        'name' => $variant->name,
                        'unit' => $variant->unit,
                        'purchase_price' => $variant->purchase_price,
                        'barcode' => $variant->barcode,
                        'sku' => $variant->sku,
                    ];
                })->values()
            ];
        })
    ) }};
</script>
    <div style="margin:12px 0 16px;display:flex;gap:8px;align-items:center;flex-wrap:wrap">
        <input type="search" id="purchaseProductSearch" placeholder="ابحث باسم المنتج أو امسح QR / الباركود" autocomplete="off" style="padding:11px;width:min(520px,100%);border:1px solid #bbb;border-radius:8px">
        <button type="button" id="purchaseCameraButton" style="padding:11px 14px;border:0;border-radius:8px;background:#0d6efd;color:#fff;cursor:pointer">📷 مسح بالكاميرا</button>
        <small id="purchaseSearchHint" style="color:#64748b">اكتب اسم المنتج أو امسح الكود ثم اضغط Enter</small>
    </div>
    <div id="purchaseCameraModal" hidden style="position:fixed;inset:0;z-index:99999;background:rgba(0,0,0,.82);padding:18px;overflow:auto;">
        <div style="max-width:520px;margin:5vh auto;background:#fff;border-radius:12px;padding:16px;text-align:center;">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:12px;">
                <strong>وجّه الكاميرا إلى QR أو الباركود</strong>
                <button type="button" id="purchaseCameraClose" style="padding:8px 12px;border:0;border-radius:7px;background:#dc3545;color:#fff;cursor:pointer">إغلاق</button>
            </div>
            <div id="purchaseCameraReader" style="width:100%;"></div>
            <small id="purchaseCameraStatus" style="display:block;margin-top:10px;color:#475569">اسمح للمتصفح باستخدام الكاميرا عند ظهور رسالة الإذن.</small>
        </div>
    </div>
    <button type="button" id="addItem"
            style="padding: 10px 15px; margin-bottom: 15px; cursor: pointer;">
        + إضافة صنف
    </button>

  <table width="100%" border="1" cellpadding="10" cellspacing="0"
       style="border-collapse: collapse; text-align: center;">

    <thead style="background: #eee;">
        <tr>
            <th>المنتج</th>
            <th>العبوة</th>
            <th>الكمية</th>
            <th>سعر الشراء</th>
            <th>الإجمالي</th>
            <th>حذف</th>
        </tr>
    </thead>

    <tbody id="itemsTableBody">
        <tr class="item-row">
            <td>
                <select name="items[0][product_id]" class="product-select"
                        style="padding: 8px;">
                    <option value="">اختر المنتج</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" data-category="{{ $product->category_id }}" data-name="{{ e($product->name) }}">
                            {{ $product->name }}
                        </option>
                    @endforeach
                </select>
            </td>

            <td>
                <select name="items[0][product_variant_id]"
                        class="variant-select" style="padding: 8px;">
                    <option value="">اختر العبوة</option>
                </select>
            </td>

            <td>
                <input type="number" name="items[0][quantity]"
                       class="quantity-input"
                       min="0.001" step="0.001" style="width: 90px;">
            </td>

            <td>
                <input type="number" name="items[0][unit_cost]"
                       class="unit-cost-input"
                       min="0" step="0.01" style="width: 100px;">
            </td>

            <td>
                <span class="item-total">0.00</span>
            </td>

            <td>
                <button type="button" class="remove-item">حذف</button>
            </td>
        </tr>
    </tbody>
</table>
<div style="margin-top: 20px; text-align: left; font-size: 20px;">
    <strong>إجمالي الفاتورة:</strong>
    <span id="invoiceTotal">0.00</span> جنيه
</div>
<div style="margin-top: 15px; text-align: left;">
    <label>خصم الفاتورة:</label>
    <input type="number" name="discount_amount"
           id="discountAmount"
           min="0" step="0.01" value="0"
           style="padding: 8px; width: 150px;">
    جنيه
</div>

<div style="margin-top: 15px; text-align: left; font-size: 20px;">
    <strong>الصافي بعد الخصم:</strong>
    <span id="netTotal">0.00</span> جنيه
</div>
<div style="margin-top: 15px; text-align: left;">
    <label>المبلغ المدفوع:</label>
    <input type="number" name="paid_amount"
           id="paidAmount"
           min="0" step="0.01" value="0"
           style="padding: 8px; width: 150px;">
    جنيه
</div>

<div style="margin-top: 15px; text-align: left; font-size: 20px;">
    <strong>المبلغ المتبقي:</strong>
    <span id="remainingAmount">0.00</span> جنيه
</div>
<div style="margin-top: 20px; text-align: center;">
    <button type="submit"
        style="background: #198754; color: white; border: none; padding: 12px 30px; border-radius: 6px; cursor: pointer; font-size: 16px;">
        حفظ فاتورة الشراء
    </button>
</div>
</form>


</div>
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
const itemsTableBody = document.getElementById('itemsTableBody');
const addItemButton = document.getElementById('addItem');

let activeCategoryFilter = 'all';

function applyProductFilters() {
    const term = (purchaseSearch?.value || '').trim().toLocaleLowerCase();
    document.querySelectorAll('.product-select').forEach(function (select) {
        Array.from(select.options).forEach(function (option) {
            if (!option.value) return;
            const matchesCategory = activeCategoryFilter === 'all' ||
                option.dataset.category === activeCategoryFilter;
            const name = (option.dataset.name || option.textContent).toLocaleLowerCase();
            const matchesSearch = !term || name.includes(term);
            // لا نخفي المنتج المحدد بالفعل داخل صفه حتى لا نفقد اختيار المستخدم.
            option.hidden = !(matchesCategory && matchesSearch) && option.value !== select.value;
        });
    });
}

function applyCategoryFilter() {
    document.querySelectorAll('.product-select').forEach(function (select) {
        const currentValue = select.value;
        Array.from(select.options).forEach(function (option) {
            if (!option.value) return;
            const matchesCategory = activeCategoryFilter === 'all' || option.dataset.category === activeCategoryFilter;
            const term = (purchaseSearch ? purchaseSearch.value : '').trim().toLocaleLowerCase();
            const name = (option.dataset.name || option.textContent).toLocaleLowerCase();
            const matchesSearch = !term || name.includes(term);
            // Keep the selected option visible; filtering must not erase existing invoice lines.
            option.hidden = !(matchesCategory && matchesSearch) && option.value !== currentValue;
        });
    });
    calculateInvoiceTotal();
}

document.querySelectorAll('.category-filter').forEach(function (button) {
    button.addEventListener('click', function () {
        activeCategoryFilter = this.dataset.category;
        document.querySelectorAll('.category-filter').forEach(el => {
            el.style.borderColor = '#ddd';
            el.style.background = '#fff';
        });
        this.style.borderColor = '#198754';
        this.style.background = '#e8f5ee';
        applyCategoryFilter();
    });
});

function updateRow(row) {
    const productSelect = row.querySelector('.product-select');
    const variantSelect = row.querySelector('.variant-select');
    const quantityInput = row.querySelector('.quantity-input');
    const unitCostInput = row.querySelector('.unit-cost-input');
    const itemTotal = row.querySelector('.item-total');

    productSelect.addEventListener('change', function () {
        const productId = this.value;

        variantSelect.innerHTML = '<option value="">اختر العبوة</option>';
        unitCostInput.value = '';
        calculateTotal();

        if (!productId || !productsVariants[productId]) {
            return;
        }

        productsVariants[productId].forEach(function (variant) {
            const option = document.createElement('option');

            option.value = variant.id;
            option.textContent = variant.name + ' - ' + variant.unit;
            option.dataset.purchasePrice = variant.purchase_price;
            option.dataset.barcode = variant.barcode || '';
            option.dataset.sku = variant.sku || '';

            variantSelect.appendChild(option);
        });
    });

    variantSelect.addEventListener('change', function () {
        const selectedOption = this.options[this.selectedIndex];

        unitCostInput.value =
            selectedOption.dataset.purchasePrice || '';

        calculateTotal();
    });

    quantityInput.addEventListener('input', calculateTotal);
    unitCostInput.addEventListener('input', calculateTotal);

    function calculateTotal() {
        const quantity = parseFloat(quantityInput.value) || 0;
        const unitCost = parseFloat(unitCostInput.value) || 0;

        itemTotal.textContent = (quantity * unitCost).toFixed(2);

        calculateInvoiceTotal();
    }
}
function calculateInvoiceTotal() {
    let total = 0;

    document.querySelectorAll('.item-total').forEach(function (item) {
        total += parseFloat(item.textContent) || 0;
    });

    document.getElementById('invoiceTotal').textContent =
        total.toFixed(2);

    calculateNetTotal();
    calculateRemainingAmount();
}

function calculateNetTotal() {
    const invoiceTotal = parseFloat(
        document.getElementById('invoiceTotal').textContent
    ) || 0;

    const discount = parseFloat(
        document.getElementById('discountAmount').value
    ) || 0;

    const netTotal = Math.max(0, invoiceTotal - discount);

    document.getElementById('netTotal').textContent =
        netTotal.toFixed(2);
}

function calculateRemainingAmount() {
    const netTotal = parseFloat(
        document.getElementById('netTotal').textContent
    ) || 0;

    const paidAmount = parseFloat(
        document.getElementById('paidAmount').value
    ) || 0;

    const remaining = Math.max(0, netTotal - paidAmount);

    document.getElementById('remainingAmount').textContent =
        remaining.toFixed(2);
}

function updateNames() {
    const rows = itemsTableBody.querySelectorAll('.item-row');

    rows.forEach(function (row, index) {
        row.querySelector('.product-select').name =
            `items[${index}][product_id]`;

        row.querySelector('.variant-select').name =
            `items[${index}][product_variant_id]`;

        row.querySelector('.quantity-input').name =
            `items[${index}][quantity]`;

        row.querySelector('.unit-cost-input').name =
            `items[${index}][unit_cost]`;
    });
}

function addNewPurchaseRow() {
    const firstRow = itemsTableBody.querySelector('.item-row');
    const newRow = firstRow.cloneNode(true);

    newRow.querySelector('.product-select').value = '';
    newRow.querySelectorAll('.product-select option').forEach(option => option.hidden = false);
    newRow.querySelector('.variant-select').innerHTML = '<option value="">اختر العبوة</option>';
    newRow.querySelector('.quantity-input').value = '';
    newRow.querySelector('.unit-cost-input').value = '';
    newRow.querySelector('.item-total').textContent = '0.00';

    itemsTableBody.appendChild(newRow);
    updateRow(newRow);
    updateNames();
    applyProductFilters();
    calculateInvoiceTotal();
    return newRow;
}

function getNextEmptyPurchaseRow() {
    let row = [...itemsTableBody.querySelectorAll('.item-row')].find(function (itemRow) {
        return !itemRow.querySelector('.product-select').value;
    });
    if (!row) row = addNewPurchaseRow();
    return row;
}

function addNewPurchaseRow() {
    const firstRow = itemsTableBody.querySelector('.item-row');
    const newRow = firstRow.cloneNode(true);
    const productSelect = newRow.querySelector('.product-select');
    productSelect.value = '';
    Array.from(productSelect.options).forEach(option => option.hidden = false);
    newRow.querySelector('.variant-select').innerHTML = '<option value="">اختر العبوة</option>';
    newRow.querySelector('.quantity-input').value = '';
    newRow.querySelector('.unit-cost-input').value = '';
    newRow.querySelector('.item-total').textContent = '0.00';
    itemsTableBody.appendChild(newRow);
    updateRow(newRow);
    updateNames();
    applyCategoryFilter();
    calculateInvoiceTotal();
    return newRow;
}

function getEmptyPurchaseRow() {
    const rows = Array.from(itemsTableBody.querySelectorAll('.item-row'));
    // Reuse only a completely untouched row; never reuse a row containing a selected product.
    const empty = rows.find(row => {
        return !row.querySelector('.product-select').value &&
            !row.querySelector('.variant-select').value &&
            !row.querySelector('.quantity-input').value &&
            !row.querySelector('.unit-cost-input').value;
    });
    return empty || addNewPurchaseRow();
}

addItemButton.addEventListener('click', function () {
    const row = addNewPurchaseRow();
    row.querySelector('.product-select').focus();
});

itemsTableBody.addEventListener('click', function (event) {
    if (event.target.classList.contains('remove-item')) {
        const rows = itemsTableBody.querySelectorAll('.item-row');

        if (rows.length > 1) {
            event.target.closest('.item-row').remove();

            updateNames();
            calculateInvoiceTotal();
        }
    }
});

const purchaseSearch = document.getElementById('purchaseProductSearch');
const purchaseSearchHint = document.getElementById('purchaseSearchHint');

// Mobile camera scanner for QR codes and common product barcodes.
const purchaseCameraButton = document.getElementById('purchaseCameraButton');
const purchaseCameraClose = document.getElementById('purchaseCameraClose');
const purchaseCameraModal = document.getElementById('purchaseCameraModal');
const purchaseCameraStatus = document.getElementById('purchaseCameraStatus');
let purchaseCameraScanner = null;
let purchaseCameraStarting = false;

async function stopPurchaseCamera() {
    if (purchaseCameraScanner && purchaseCameraScanner.isScanning) {
        try { await purchaseCameraScanner.stop(); } catch (error) { /* camera may already be stopped */ }
    }
    if (purchaseCameraScanner) {
        try { await purchaseCameraScanner.clear(); } catch (error) { /* ignore cleanup errors */ }
    }
    purchaseCameraScanner = null;
    purchaseCameraStarting = false;
    purchaseCameraModal.hidden = true;
}

purchaseCameraButton.addEventListener('click', async function () {
    if (purchaseCameraStarting) return;
    if (!window.Html5Qrcode) {
        purchaseSearchHint.textContent = 'تعذر تحميل أداة الكاميرا. تأكد من اتصال الإنترنت ثم أعد المحاولة.';
        return;
    }
    if (!window.isSecureContext && location.hostname !== 'localhost' && location.hostname !== '127.0.0.1') {
        purchaseSearchHint.textContent = 'لاستخدام الكاميرا من الموبايل، افتح الموقع من خلال اتصال HTTPS آمن.';
        return;
    }

    purchaseCameraStarting = true;
    purchaseCameraModal.hidden = false;
    purchaseCameraStatus.textContent = 'جاري تشغيل الكاميرا...';
    purchaseCameraScanner = new Html5Qrcode('purchaseCameraReader', {
        formatsToSupport: [
            Html5QrcodeSupportedFormats.QR_CODE,
            Html5QrcodeSupportedFormats.EAN_13,
            Html5QrcodeSupportedFormats.EAN_8,
            Html5QrcodeSupportedFormats.UPC_A,
            Html5QrcodeSupportedFormats.UPC_E,
            Html5QrcodeSupportedFormats.CODE_128,
            Html5QrcodeSupportedFormats.CODE_39,
            Html5QrcodeSupportedFormats.ITF,
            Html5QrcodeSupportedFormats.DATA_MATRIX
        ],
        verbose: false
    });

    try {
        await purchaseCameraScanner.start(
            { facingMode: 'environment' },
            { fps: 10, qrbox: { width: 260, height: 180 }, aspectRatio: 1.4 },
            async function (decodedText) {
                const scannedCode = String(decodedText || '').trim();
                if (!scannedCode) return;
                await stopPurchaseCamera();
                purchaseSearch.value = scannedCode;
                purchaseSearch.dispatchEvent(new KeyboardEvent('keydown', { key: 'Enter', bubbles: true }));
                purchaseSearch.focus();
            },
            function () { /* no match in this video frame */ }
        );
        purchaseCameraStarting = false;
        purchaseCameraStatus.textContent = 'الكاميرا تعمل. قرّب الكود داخل الإطار حتى يتم قراءته.';
    } catch (error) {
        purchaseCameraStatus.textContent = 'لم نتمكن من تشغيل الكاميرا. تأكد من السماح باستخدامها وأنها غير مستخدمة في تطبيق آخر.';
        purchaseCameraStarting = false;
        if (purchaseCameraScanner) {
            try { await purchaseCameraScanner.clear(); } catch (cleanupError) { /* ignore */ }
            purchaseCameraScanner = null;
        }
    }
});

purchaseCameraClose.addEventListener('click', stopPurchaseCamera);
purchaseCameraModal.addEventListener('click', function (event) {
    if (event.target === purchaseCameraModal) stopPurchaseCamera();
});

function choosePurchaseVariant(productId, variantId) {
    // Each QR/barcode scan is assigned to its own untouched row.
    const row = getEmptyPurchaseRow();
    const productSelect = row.querySelector('.product-select');
    productSelect.value = String(productId);
    productSelect.dispatchEvent(new Event('change', { bubbles: true }));

    const variantSelect = row.querySelector('.variant-select');
    variantSelect.value = String(variantId);
    if (variantSelect.value !== String(variantId)) {
        purchaseSearchHint.textContent = 'تم العثور على المنتج، لكن العبوة غير متاحة لهذا المنتج.';
        return;
    }
    variantSelect.dispatchEvent(new Event('change', { bubbles: true }));
    row.querySelector('.quantity-input').focus();
}

purchaseSearch.addEventListener('input', function () {
    const term = this.value.trim().toLocaleLowerCase();
    document.querySelectorAll('.product-select').forEach(select => {
        Array.from(select.options).forEach(option => {
            if (!option.value) return;
            const name = (option.dataset.name || option.textContent).toLocaleLowerCase();
            const matchesCategory = activeCategoryFilter === 'all' || option.dataset.category === activeCategoryFilter;
            option.hidden = !(matchesCategory && (!term || name.includes(term))) && option.value !== select.value;
        });
    });
    if (!term) purchaseSearchHint.textContent = 'اكتب اسم المنتج أو امسح الكود ثم اضغط Enter';
});

purchaseSearch.addEventListener('keydown', function (event) {
    if (event.key !== 'Enter') return;
    event.preventDefault();
    const term = this.value.trim().toLocaleLowerCase();
    if (!term) return;

    let codeMatch = null;
    Object.entries(productsVariants).some(([productId, variants]) => {
        const found = variants.find(variant =>
            String(variant.barcode || '').trim().toLocaleLowerCase() === term ||
            String(variant.sku || '').trim().toLocaleLowerCase() === term
        );
        if (found) {
            codeMatch = { productId, variantId: found.id };
            return true;
        }
        return false;
    });

    if (codeMatch) {
        choosePurchaseVariant(codeMatch.productId, codeMatch.variantId);
        purchaseSearchHint.textContent = 'تمت إضافة الصنف في سطر مستقل مع الاحتفاظ بالأصناف السابقة.';
        this.value = '';
        this.dispatchEvent(new Event('input'));
        return;
    }

    const matches = Array.from(document.querySelectorAll('#itemsTableBody .product-select option'))
        .filter(option => option.value &&
            (option.dataset.name || option.textContent).toLocaleLowerCase().includes(term));
    const uniqueMatches = Array.from(new Map(matches.map(option => [option.value, option])).values());

    if (uniqueMatches.length) {
        const row = getEmptyPurchaseRow();
        const select = row.querySelector('.product-select');
        select.value = uniqueMatches[0].value;
        select.dispatchEvent(new Event('change', { bubbles: true }));
        row.querySelector('.variant-select').focus();
        purchaseSearchHint.textContent = 'تم اختيار المنتج في سطر مستقل؛ اختر العبوة المناسبة.';
    } else {
        purchaseSearchHint.textContent = 'لم يتم العثور على منتج بهذا الاسم أو الكود.';
    }
});

updateRow(itemsTableBody.querySelector('.item-row'));
document.getElementById('discountAmount').addEventListener(
    'input',
    calculateNetTotal
);

calculateNetTotal();
document.getElementById('paidAmount').addEventListener(
    'input',
    calculateRemainingAmount
);

calculateRemainingAmount();
</script>
</div>
@endsection

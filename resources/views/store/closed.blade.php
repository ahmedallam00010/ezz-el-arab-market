<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="refresh" content="60">
    <title>المتجر مغلق مؤقتاً</title>
    <style>
        *{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;padding:24px;background:#f4f7f5;color:#18352a;font-family:Tahoma,Arial,sans-serif}
        .notice{width:min(100%,620px);padding:42px 30px;background:#fff;border-radius:22px;text-align:center;box-shadow:0 12px 45px rgba(0,0,0,.08)}
        .symbol{width:76px;height:76px;margin:0 auto 22px;border-radius:50%;display:grid;place-items:center;background:#e5f3eb;font-size:36px}
        h1{margin:0 0 14px;font-size:28px;color:#198754}.message{font-size:17px;line-height:1.9;color:#52645b}
        .time{margin:24px auto 0;padding:18px;background:#f3f8f5;border-radius:14px;font-size:17px;line-height:1.8}
        .time strong{display:block;color:#198754;font-size:21px}
    </style>
</head>
<body>
    <main class="notice">
        <div class="symbol">🔒</div>
        <h1>المتجر مغلق مؤقتاً</h1>
        <p class="message">{{ $closureMessage ?? ($settings->storefront_closure_message ?: 'نعتذر عن استقبال الطلبات حالياً. نعمل على تجهيز المتجر لاستقبالكم قريباً.') }}</p>
        @if($reopensAt)
            <div class="time">سيتم فتح المتجر مرة أخرى يوم
                <strong>{{ $reopensAt->timezone(config('app.timezone'))->format('Y-m-d') }}</strong>
                الساعة <strong>{{ $reopensAt->timezone(config('app.timezone'))->format('h:i A') }}</strong>
            </div>
        @endif
    </main>
</body>
</html>

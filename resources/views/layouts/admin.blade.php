<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'لوحة الإدارة') | عز العرب ماركت</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="{{ asset('css/admin-polish.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root{--market-green:#146c43;--market-bg:#f4f7f5;--market-ink:#24332b}
        *{box-sizing:border-box}
        body{font-family:Tahoma,Arial,sans-serif;background:var(--market-bg);color:var(--market-ink);min-height:100vh}
        .market-shell{max-width:1600px;margin:auto;padding:0 18px 30px}
        .market-navbar{background:linear-gradient(110deg,#0f5132,#198754);box-shadow:0 4px 18px #0b38231c;margin-bottom:22px}
        .market-navbar .navbar-brand{font-weight:800;color:#fff;letter-spacing:.1px}
        .market-navbar .nav-link{color:#eaf5ef;border-radius:9px;padding:.55rem .8rem;margin:.12rem}
        .market-navbar .nav-link:hover,.market-navbar .nav-link.active{background:#ffffff24;color:white}
        .market-navbar .navbar-toggler{border-color:#ffffff80}
        .market-navbar .navbar-toggler-icon{filter:brightness(0) invert(1)}
        .page-heading{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin:4px 0 20px}
        .page-heading h1,.page-heading h2{margin:0;font-size:1.35rem;font-weight:800;color:#145c39}
        .card,.panel{border:0;border-radius:14px;box-shadow:0 3px 16px #163b2510}
        .table-responsive{border-radius:12px}
        .table{vertical-align:middle;margin-bottom:0}
        .table thead th{white-space:nowrap;background:#edf4ef;color:#244b35;border-bottom:0}
        .btn{border-radius:8px;font-weight:600}
        .form-control,.form-select{border-radius:8px;min-height:40px}
        .alert{border:0;border-radius:10px}
        .pagination{flex-wrap:wrap;gap:3px}
        @media(max-width:767px){.market-shell{padding:0 10px 22px}.market-navbar{margin-bottom:14px}.page-heading h1,.page-heading h2{font-size:1.15rem}}
    </style>
    @stack('styles')
</head>
<body>
    @include('partials.admin-navbar')
    <main class="market-shell">
        @yield('content')
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @auth
    <div id="orderAlertBar" class="position-fixed bottom-0 start-0 m-3 p-3 bg-white border rounded-3 shadow" style="z-index:1080;max-width:320px"><div class="fw-bold text-success">🔔 طلبات جديدة</div><div id="orderAlertText" class="small my-2"></div><button type="button" id="enableOrderSound" class="btn btn-sm btn-success">تفعيل صوت التنبيه</button> <a class="btn btn-sm btn-outline-success" href="{{ route('sales.index',['status'=>'pending']) }}">مراجعة الفواتير</a></div>
    <!-- <script>
    (()=>{const endpoint=@json(route('dashboard.order-notifications'));let known=new Set();let audioEnabled=false;let ctx=null;const bar=document.getElementById('orderAlertBar'),txt=document.getElementById('orderAlertText'),enable=document.getElementById('enableOrderSound');function beep(){if(!audioEnabled||!ctx)return;try{const o=ctx.createOscillator(),g=ctx.createGain();o.type='sine';o.frequency.value=880;g.gain.value=.12;o.connect(g);g.connect(ctx.destination);o.start();o.stop(ctx.currentTime+.22)}catch(e){}}enable?.addEventListener('click',async()=>{try{ctx=ctx||new(window.AudioContext||window.webkitAudioContext)();await ctx.resume();audioEnabled=true;beep();enable.textContent='صوت التنبيه مفعّل'}catch(e){enable.textContent='تعذر تفعيل الصوت'}});async function check(){try{const r=await fetch(endpoint,{headers:{'Accept':'application/json'},cache:'no-store'});if(!r.ok)return;const d=await r.json();const list=d.latest||[];const ids=list.map(x=>String(x.id));const fresh=ids.filter(id=>!known.has(id));if(known.size&&fresh.length)beep();ids.forEach(id=>known.add(id));if(list.length){txt.textContent='طلبات معلقة: '+d.count+' — أحدث فاتورة: '+(list[0].invoice_number||'')}else{txt.textContent='لا توجد طلبات جديدة حالياً. سيصدر تنبيه عند وصول طلب.'}if(known.size>100)known=new Set(ids)}catch(e){}}check();setInterval(check,12000)})();
    </script> -->

<script>
(()=>{
    const endpoint = @json(route('dashboard.order-notifications'));

    const activeKey = 'ezz_market_active_alerts_v1';
    const ackKey = 'ezz_market_ack_alerts_v1';
    const baselineKey = 'ezz_market_seen_web_orders_v1';
    const soundKey = 'ezz_market_sound_enabled_v1';

    let known = new Set();
    let active = new Set();
    let acknowledged = new Set();

    let audioEnabled = localStorage.getItem(soundKey) === '1';
    let ctx = null;
    let lastRing = 0;

    const txt = document.getElementById('orderAlertText');
    const enable = document.getElementById('enableOrderSound');

    function readSet(key) {
        try {
            return new Set(JSON.parse(localStorage.getItem(key) || '[]').map(String));
        } catch(e) {
            return new Set();
        }
    }

    function saveSet(key, set) {
        try {
            localStorage.setItem(key, JSON.stringify([...set].slice(-300)));
        } catch(e) {}
    }

    known = readSet(baselineKey);
    active = readSet(activeKey);
    acknowledged = readSet(ackKey);

    function updateButton() {
        if (!enable) return;

        enable.textContent = audioEnabled
            ? 'إيقاف صوت التنبيه'
            : 'تفعيل صوت التنبيه';

        enable.disabled = false;
        enable.classList.toggle('btn-success', !audioEnabled);
        enable.classList.toggle('btn-danger', audioEnabled);
    }

    // فتح الفاتورة يوقف تنبيهها فقط، ولا يلغي تفعيل الجرس.
    const currentSaleId =
        document.querySelector('[data-web-sale-id]')?.dataset.webSaleId;

    if (currentSaleId) {
        acknowledged.add(String(currentSaleId));
        active.delete(String(currentSaleId));

        saveSet(ackKey, acknowledged);
        saveSet(activeKey, active);
    }

    function beep() {
        if (!audioEnabled || !ctx || ctx.state !== 'running') return;

        try {
            const oscillator = ctx.createOscillator();
            const gain = ctx.createGain();

            oscillator.type = 'sine';
            oscillator.frequency.value = 880;
            gain.gain.value = 0.12;

            oscillator.connect(gain);
            gain.connect(ctx.destination);

            oscillator.start();
            oscillator.stop(ctx.currentTime + 0.35);
        } catch(e) {}
    }

    async function fetchOrders() {
        const response = await fetch(endpoint, {
            headers: {'Accept':'application/json'},
            cache: 'no-store'
        });

        if (!response.ok) throw new Error('Request failed');
        return await response.json();
    }

    async function enableSound() {
        const AudioContextClass =
            window.AudioContext || window.webkitAudioContext;

        if (!AudioContextClass) {
            throw new Error('Audio unavailable');
        }

        ctx = ctx || new AudioContextClass();
        await ctx.resume();

        // لا نشغّل صوتًا عند التفعيل، ولا نعتبر الطلبات القديمة جديدة.
        const data = await fetchOrders();

        known = new Set((data.latest || []).map(x => String(x.id)));
        saveSet(baselineKey, known);

        audioEnabled = true;
        localStorage.setItem(soundKey, '1');

        updateButton();

        if (txt) {
            txt.textContent = 'التنبيه مفعّل. سيتم تنبيهك عند وصول فاتورة جديدة.';
        }
    }

    function disableSound() {
        audioEnabled = false;
        localStorage.setItem(soundKey, '0');

        updateButton();

        if (txt) {
            txt.textContent = 'تم إيقاف صوت التنبيه يدويًا.';
        }
    }

    enable?.addEventListener('click', async () => {
        try {
            if (audioEnabled) {
                disableSound();
            } else {
                await enableSound();
            }
        } catch(e) {
            if (txt) {
                txt.textContent = 'تعذر تشغيل الصوت. حاول مرة أخرى.';
            }
        }
    });

    async function check() {
        try {
            acknowledged = readSet(ackKey);

            for (const id of acknowledged) {
                active.delete(id);
            }

            const data = await fetchOrders();
            const list = data.latest || [];

            for (const order of list) {
                const id = String(order.id);

                if (!known.has(id)) {
                    known.add(id);

                    if (!acknowledged.has(id)) {
                        active.add(id);
                    }
                }
            }

            saveSet(baselineKey, known);
            saveSet(activeKey, active);

            if (!txt) return;

            if (active.size > 0) {
                txt.textContent =
                    'طلبات جديدة لم تتم مراجعتها: ' + active.size;
            } else {
                txt.textContent = audioEnabled
                    ? 'التنبيه مفعّل. لا توجد فواتير جديدة تنتظر المراجعة.'
                    : 'صوت التنبيه متوقف.';
            }

        } catch(e) {}
    }

    // تكرار صوت الجرس كل 3 ثوانٍ للفواتير غير المفتوحة.
    setInterval(() => {
        acknowledged = readSet(ackKey);

        for (const id of acknowledged) {
            active.delete(id);
        }

        if (active.size > 0 && audioEnabled) {
            const now = Date.now();

            if (now - lastRing >= 3000) {
                beep();
                lastRing = now;
            }
        }

        saveSet(activeKey, active);
    }, 500);

    window.addEventListener('storage', event => {
        if (event.key === ackKey) {
            acknowledged = readSet(ackKey);

            for (const id of acknowledged) {
                active.delete(id);
            }

            saveSet(activeKey, active);
        }

        if (event.key === soundKey) {
            audioEnabled = event.newValue === '1';
            updateButton();
        }
    });

    updateButton();

    check();
    setInterval(check, 5000);
})();
</script>



    @endauth
    @stack('scripts')
</body>
</html>

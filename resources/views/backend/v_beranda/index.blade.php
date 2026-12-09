@extends('backend.v_layouts.app')
@section('judul')
Dashboard
@endsection
@section('content')
@php
    $user = auth()->user();
    $adalahCustomer = $user->role === '2';
    $tabel = (new \App\Models\Pesanan)->getTable();
    $skema = \Illuminate\Support\Facades\Schema::class;
    $kolomTotal = collect(['total_bayar', 'total_harga', 'total', 'grand_total'])->first(fn($k) => $skema::hasColumn($tabel, $k));
    $punyaUser = $skema::hasColumn($tabel, 'user_id');

    $basis = function () use ($adalahCustomer, $punyaUser) {
        $q = \App\Models\Pesanan::query();
        if ($adalahCustomer && $punyaUser) { $q->where('user_id', auth()->id()); }
        return $q;
    };

    $totalPesanan = 0; $nilai = 0; $totalProduk = 0; $totalUser = 0; $totalKategori = 0;
    $statusCount = []; $terbaru = collect(); $stokMenipis = collect();
    $namaBulan = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    $tren = [];
    for ($i = 5; $i >= 0; $i--) {
        $d = now()->subMonths($i)->startOfMonth();
        $tren[$d->format('Y-m')] = ['label' => $namaBulan[$d->month - 1] . ' ' . $d->format('y'), 'n' => 0, 'rp' => 0];
    }
    $terlaris = collect(); $perKategori = collect();

    try { $totalPesanan = $basis()->count(); } catch (\Throwable $e) {}
    try { $nilai = $kolomTotal ? (float) $basis()->sum($kolomTotal) : 0; } catch (\Throwable $e) {}
    try { $totalProduk = \App\Models\Produk::where('status', 1)->count(); } catch (\Throwable $e) {}
    try { $totalUser = \App\Models\User::where('role', '2')->count(); } catch (\Throwable $e) {}
    try { $totalKategori = \App\Models\Kategori::count(); } catch (\Throwable $e) {}
    try { $statusCount = $basis()->selectRaw('status, COUNT(*) as n')->groupBy('status')->pluck('n', 'status')->toArray(); } catch (\Throwable $e) {}
    try {
        foreach ($basis()->where('created_at', '>=', now()->subMonths(5)->startOfMonth())->get() as $p) {
            $k = optional($p->created_at)->format('Y-m');
            if ($k && isset($tren[$k])) {
                $tren[$k]['n']++;
                if ($kolomTotal) { $tren[$k]['rp'] += (float) $p->{$kolomTotal}; }
            }
        }
    } catch (\Throwable $e) {}
    try { $terbaru = $basis()->latest()->take(6)->get(); } catch (\Throwable $e) {}
    try { $terlaris = \App\Models\Produk::withCount('pesananDetail')->where('status', 1)->orderByDesc('pesanan_detail_count')->take(5)->get(); } catch (\Throwable $e) {}
    try { $perKategori = \App\Models\Kategori::withCount('produk')->get(); } catch (\Throwable $e) {}
    try { if (!$adalahCustomer) { $stokMenipis = \App\Models\Produk::where('status', 1)->orderBy('stok')->take(5)->get(); } } catch (\Throwable $e) {}

    $selesai = collect($statusCount)->filter(fn($v, $k) => stripos($k, 'selesai') !== false)->sum();

    if ($adalahCustomer) {
        $kartu = [
            ['Pesanan Saya', $totalPesanan, 'fa-bag-shopping', '#27a9e3', '#4f8cff', ''],
            ['Total Belanja', $nilai, 'fa-wallet', '#7c5cff', '#b06bff', 'Rp '],
            ['Pesanan Selesai', $selesai, 'fa-circle-check', '#20c997', '#12a67b', ''],
            ['Produk Tersedia', $totalProduk, 'fa-box-open', '#ff8a4c', '#f8694a', ''],
        ];
    } else {
        $kartu = [
            ['Total Pesanan', $totalPesanan, 'fa-cart-shopping', '#27a9e3', '#4f8cff', ''],
            ['Nilai Transaksi', $nilai, 'fa-coins', '#7c5cff', '#b06bff', 'Rp '],
            ['Produk Aktif', $totalProduk, 'fa-box-open', '#ff8a4c', '#f8694a', ''],
            ['Customer', $totalUser, 'fa-users', '#20c997', '#12a67b', ''],
        ];
    }

    $warnaStatus = function ($s) {
        $s = strtolower((string) $s);
        if (str_contains($s, 'selesai')) return '#20c997';
        if (str_contains($s, 'kirim')) return '#27a9e3';
        if (str_contains($s, 'batal')) return '#ef5350';
        if (str_contains($s, 'bayar') || str_contains($s, 'proses') || str_contains($s, 'menunggu')) return '#ffb22b';
        return '#8d97ad';
    };

    $dataJs = [
        'tren' => array_values($tren),
        'status' => ['label' => array_keys($statusCount), 'data' => array_values($statusCount), 'warna' => array_map($warnaStatus, array_keys($statusCount))],
        'terlaris' => ['label' => $terlaris->pluck('nama_produk')->values(), 'data' => $terlaris->pluck('pesanan_detail_count')->values()],
        'kategori' => ['label' => $perKategori->pluck('nama_kategori')->values(), 'data' => $perKategori->pluck('produk_count')->values()],
    ];
@endphp

<style>
.dx { --dx-ease: cubic-bezier(.22, 1, .36, 1); }
.dx * { box-sizing: border-box; }
.dx-hero { position: relative; overflow: hidden; border-radius: 18px; padding: 26px 28px; color: #fff; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; background: linear-gradient(120deg, #1b2330, #27407a, #7c5cff, #27a9e3); background-size: 300% 300%; animation: dxBg 12s ease infinite, dxIn .7s var(--dx-ease) both; box-shadow: 0 14px 36px rgba(39, 64, 122, .35); }
.dx-blob { position: absolute; border-radius: 50%; filter: blur(2px); opacity: .22; background: #fff; animation: dxFloat 9s ease-in-out infinite; pointer-events: none; }
.dx-blob.b1 { width: 160px; height: 160px; right: -30px; top: -50px; }
.dx-blob.b2 { width: 90px; height: 90px; right: 28%; bottom: -30px; animation-delay: -3s; }
.dx-blob.b3 { width: 60px; height: 60px; left: 38%; top: 10px; animation-delay: -6s; }
.dx-hero h2 { margin: 6px 0 2px; font-weight: 800; font-size: 26px; color: #fff; position: relative; }
.dx-hero p { margin: 0; opacity: .85; font-size: 13px; position: relative; }
.dx-live { display: inline-flex; align-items: center; gap: 7px; font-size: 11px; font-weight: 700; letter-spacing: 2px; background: rgba(255, 255, 255, .16); padding: 4px 10px; border-radius: 20px; position: relative; }
.dx-live i { width: 8px; height: 8px; border-radius: 50%; background: #3dffb0; animation: dxPulse 1.6s ease-out infinite; }
.dx-clock { text-align: right; position: relative; }
.dx-clock #dxJam { font-size: 34px; font-weight: 800; letter-spacing: 2px; font-variant-numeric: tabular-nums; }
.dx-clock #dxTgl { font-size: 12px; opacity: .85; }

.dx-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-top: 18px; }
.dx-stat { position: relative; overflow: hidden; border-radius: 16px; padding: 18px; color: #fff; background: linear-gradient(135deg, var(--c1), var(--c2)); box-shadow: 0 10px 26px rgba(31, 45, 61, .18); transition: transform .3s var(--dx-ease), box-shadow .3s ease; }
.dx-stat:hover { transform: translateY(-6px) scale(1.02); box-shadow: 0 18px 38px rgba(31, 45, 61, .28); }
.dx-stat::after { content: ""; position: absolute; width: 120px; height: 120px; right: -30px; bottom: -40px; border-radius: 50%; background: rgba(255, 255, 255, .16); transition: transform .5s var(--dx-ease); }
.dx-stat:hover::after { transform: scale(1.5); }
.dx-stat .ik { width: 44px; height: 44px; border-radius: 12px; background: rgba(255, 255, 255, .2); display: flex; align-items: center; justify-content: center; font-size: 20px; animation: dxBob 3.2s ease-in-out infinite; }
.dx-stat .nilai { margin-top: 14px; font-size: 26px; font-weight: 800; line-height: 1.1; font-variant-numeric: tabular-nums; word-break: break-all; }
.dx-stat .label { font-size: 12px; opacity: .9; letter-spacing: .5px; margin-top: 2px; }

.dx-grid { display: grid; grid-template-columns: repeat(12, 1fr); gap: 16px; margin-top: 18px; }
.dx-card { background: #fff; border-radius: 16px; padding: 18px; box-shadow: 0 6px 22px rgba(31, 45, 61, .08); transition: transform .3s var(--dx-ease), box-shadow .3s ease; min-width: 0; }
.dx-card:hover { transform: translateY(-4px); box-shadow: 0 14px 32px rgba(31, 45, 61, .14); }
.dx-card h5 { margin: 0 0 12px; font-size: 14px; font-weight: 700; color: #1b2330; display: flex; align-items: center; gap: 8px; }
.dx-card h5 i { color: #27a9e3; }
.c8 { grid-column: span 8; } .c4 { grid-column: span 4; } .c6 { grid-column: span 6; } .c7 { grid-column: span 7; } .c5 { grid-column: span 5; } .c12 { grid-column: span 12; }
.dx-chart { position: relative; height: 270px; }
.dx-kosong { height: 100%; display: flex; align-items: center; justify-content: center; color: #a0a8b8; font-size: 13px; }

.dx-list { list-style: none; margin: 0; padding: 0; }
.dx-list li { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 10px 0; border-bottom: 1px solid #f0f2f6; font-size: 13px; }
.dx-list li:last-child { border-bottom: 0; }
.dx-list .kiri { min-width: 0; }
.dx-list .kode { font-weight: 700; color: #1b2330; }
.dx-list .waktu { font-size: 11px; color: #9aa3b5; }
.dx-badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; color: #fff; white-space: nowrap; }
.dx-stok { width: 100%; }
.dx-stok .baris { display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 5px; }
.dx-bar { height: 7px; border-radius: 6px; background: #eef1f6; overflow: hidden; margin-bottom: 14px; }
.dx-bar span { display: block; height: 100%; width: 0; border-radius: 6px; transition: width 1.2s var(--dx-ease); }

.dx-rv { opacity: 0; transform: translateY(26px); transition: opacity .7s var(--dx-ease), transform .7s var(--dx-ease); transition-delay: var(--d, 0ms); }
.dx-rv.on { opacity: 1; transform: none; }

@keyframes dxBg { 0%, 100% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } }
@keyframes dxFloat { 0%, 100% { transform: translate(0, 0); } 50% { transform: translate(-18px, 22px); } }
@keyframes dxPulse { 0% { box-shadow: 0 0 0 0 rgba(61, 255, 176, .7); } 100% { box-shadow: 0 0 0 10px rgba(61, 255, 176, 0); } }
@keyframes dxBob { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-4px); } }
@keyframes dxIn { from { opacity: 0; transform: translateY(-14px); } to { opacity: 1; transform: none; } }

@media (max-width: 991px) { .dx-stats { grid-template-columns: repeat(2, 1fr); } .c8, .c4, .c6, .c7, .c5 { grid-column: span 12; } }
@media (max-width: 480px) { .dx-stats { grid-template-columns: 1fr 1fr; gap: 10px; } .dx-stat .nilai { font-size: 19px; } .dx-hero h2 { font-size: 20px; } .dx-clock #dxJam { font-size: 26px; } .dx-clock { text-align: left; } }
@media (prefers-reduced-motion: reduce) { .dx *, .dx *::before, .dx *::after { animation: none !important; transition: none !important; } .dx-rv { opacity: 1; transform: none; } }
</style>

<div class="dx">
    <div class="dx-hero">
        <div class="dx-blob b1"></div><div class="dx-blob b2"></div><div class="dx-blob b3"></div>
        <div>
            <span class="dx-live"><i></i> LIVE</span>
            <h2>Halo, {{ $user->nama }} 👋</h2>
            <p>{{ $adalahCustomer ? 'Ringkasan aktivitas belanja kamu di BSI Cyber Store' : 'Ringkasan performa BSI Cyber Store hari ini' }}</p>
        </div>
        <div class="dx-clock"><div id="dxJam">--:--:--</div><div id="dxTgl"></div></div>
    </div>

    <div class="dx-stats">
        @foreach ($kartu as $i => $k)
        <div class="dx-stat dx-rv" style="--c1:{{ $k[3] }};--c2:{{ $k[4] }};--d:{{ $i * 90 }}ms">
            <div class="ik"><i class="fas {{ $k[2] }}"></i></div>
            <div class="nilai"><span>{{ $k[5] }}</span><span class="dx-count" data-n="{{ (int) $k[1] }}">0</span></div>
            <div class="label">{{ $k[0] }}</div>
        </div>
        @endforeach
    </div>

    <div class="dx-grid">
        <div class="dx-card c8 dx-rv" style="--d:100ms">
            <h5><i class="fas fa-chart-line"></i> Tren 6 Bulan Terakhir</h5>
            <div class="dx-chart"><canvas id="cTren"></canvas></div>
        </div>
        <div class="dx-card c4 dx-rv" style="--d:180ms">
            <h5><i class="fas fa-chart-pie"></i> Status Pesanan</h5>
            <div class="dx-chart"><canvas id="cStatus"></canvas></div>
        </div>
        <div class="dx-card c6 dx-rv" style="--d:120ms">
            <h5><i class="fas fa-fire"></i> Produk Terlaris</h5>
            <div class="dx-chart"><canvas id="cTerlaris"></canvas></div>
        </div>
        <div class="dx-card c6 dx-rv" style="--d:200ms">
            <h5><i class="fas fa-layer-group"></i> Produk per Kategori</h5>
            <div class="dx-chart"><canvas id="cKategori"></canvas></div>
        </div>

        <div class="dx-card {{ $adalahCustomer ? 'c12' : 'c7' }} dx-rv" style="--d:120ms">
            <h5><i class="fas fa-clock-rotate-left"></i> Pesanan Terbaru</h5>
            <ul class="dx-list">
                @forelse ($terbaru as $p)
                <li>
                    <div class="kiri">
                        <div class="kode">{{ $p->kode_pesanan ?? ('#' . $p->id) }}</div>
                        <div class="waktu">{{ optional($p->created_at)->diffForHumans() }}</div>
                    </div>
                    <div style="text-align:right">
                        @if ($kolomTotal)<div style="font-weight:700">Rp {{ number_format((float) $p->{$kolomTotal}, 0, ',', '.') }}</div>@endif
                        <span class="dx-badge" style="background:{{ $warnaStatus($p->status ?? '') }}">{{ $p->status ?? '-' }}</span>
                    </div>
                </li>
                @empty
                <li><div class="dx-kosong" style="width:100%;height:60px">Belum ada pesanan</div></li>
                @endforelse
            </ul>
        </div>

        @if (!$adalahCustomer)
        <div class="dx-card c5 dx-rv" style="--d:200ms">
            <h5><i class="fas fa-triangle-exclamation" style="color:#ffb22b"></i> Stok Paling Sedikit</h5>
            <div class="dx-stok">
                @php $maks = max(1, (int) $stokMenipis->max('stok')); @endphp
                @forelse ($stokMenipis as $pr)
                @php $pct = min(100, round(($pr->stok / $maks) * 100)); $warna = $pr->stok <= 5 ? '#ef5350' : ($pr->stok <= 15 ? '#ffb22b' : '#20c997'); @endphp
                <div class="baris"><span>{{ $pr->nama_produk }}</span><strong>{{ $pr->stok }}</strong></div>
                <div class="dx-bar"><span data-w="{{ $pct }}" style="background:{{ $warna }}"></span></div>
                @empty
                <div class="dx-kosong" style="height:60px">Belum ada produk</div>
                @endforelse
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    var D = @json($dataJs);
    var kurangGerak = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;

    // jam & tanggal live
    var hari = ['Minggu','Senin','Selasa','Rabu','Kamis',"Jum'at",'Sabtu'];
    var bln = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    function jam() {
        var n = new Date(), p = function (x) { return String(x).padStart(2, '0'); };
        document.getElementById('dxJam').textContent = p(n.getHours()) + ':' + p(n.getMinutes()) + ':' + p(n.getSeconds());
        document.getElementById('dxTgl').textContent = hari[n.getDay()] + ', ' + n.getDate() + ' ' + bln[n.getMonth()] + ' ' + n.getFullYear();
    }
    jam(); setInterval(jam, 1000);

    // hitung naik
    function hitung(el) {
        var t = parseInt(el.getAttribute('data-n'), 10) || 0;
        if (kurangGerak || t === 0) { el.textContent = t.toLocaleString('id-ID'); return; }
        var mulai = null, dur = 1400;
        function langkah(ts) {
            if (mulai === null) mulai = ts;
            var p = Math.min((ts - mulai) / dur, 1), e = 1 - Math.pow(1 - p, 4);
            el.textContent = Math.round(t * e).toLocaleString('id-ID');
            if (p < 1) requestAnimationFrame(langkah);
        }
        requestAnimationFrame(langkah);
    }

    // muncul saat terlihat
    var io = new IntersectionObserver(function (es) {
        es.forEach(function (en) {
            if (!en.isIntersecting) return;
            var el = en.target; el.classList.add('on'); io.unobserve(el);
            el.querySelectorAll('.dx-count').forEach(hitung);
            el.querySelectorAll('.dx-bar span').forEach(function (b) { b.style.width = b.getAttribute('data-w') + '%'; });
        });
    }, { threshold: .15 });
    document.querySelectorAll('.dx-rv').forEach(function (el) { io.observe(el); });

    // grafik
    function kosong(id) {
        var c = document.getElementById(id);
        c.parentElement.innerHTML = '<div class="dx-kosong">Belum ada data</div>';
    }
    function total(a) { return (a || []).reduce(function (x, y) { return x + Number(y); }, 0); }
    if (typeof Chart === 'undefined') {
        ['cTren', 'cStatus', 'cTerlaris', 'cKategori'].forEach(kosong);
        return;
    }
    Chart.defaults.font.family = 'inherit';
    Chart.defaults.animation.duration = kurangGerak ? 0 : 1400;
    Chart.defaults.animation.easing = 'easeOutQuart';
    var palet = ['#27a9e3', '#7c5cff', '#ff8a4c', '#20c997', '#ef5350', '#ffb22b', '#4f8cff', '#b06bff'];

    // tren
    var tN = D.tren.map(function (x) { return x.n; }), tR = D.tren.map(function (x) { return x.rp; });
    if (total(tN) + total(tR) === 0) { kosong('cTren'); } else {
        var cx = document.getElementById('cTren').getContext('2d');
        var g = cx.createLinearGradient(0, 0, 0, 270); g.addColorStop(0, 'rgba(124,92,255,.35)'); g.addColorStop(1, 'rgba(124,92,255,0)');
        new Chart(cx, {
            data: {
                labels: D.tren.map(function (x) { return x.label; }),
                datasets: [
                    { type: 'bar', label: 'Jumlah Pesanan', data: tN, backgroundColor: '#27a9e3', borderRadius: 8, yAxisID: 'y', order: 2 },
                    { type: 'line', label: 'Nilai Transaksi (Rp)', data: tR, borderColor: '#7c5cff', backgroundColor: g, fill: true, tension: .4, pointRadius: 4, pointBackgroundColor: '#fff', pointBorderWidth: 2, yAxisID: 'y1', order: 1 }
                ]
            },
            options: {
                maintainAspectRatio: false, interaction: { mode: 'index', intersect: false },
                plugins: { legend: { position: 'bottom', labels: { usePointStyle: true } } },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f0f2f6' } },
                    y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false }, ticks: { callback: function (v) { return v >= 1e6 ? (v / 1e6) + 'jt' : (v >= 1e3 ? (v / 1e3) + 'rb' : v); } } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    // status
    if (!D.status.data.length || total(D.status.data) === 0) { kosong('cStatus'); } else {
        new Chart(document.getElementById('cStatus'), {
            type: 'doughnut',
            data: { labels: D.status.label, datasets: [{ data: D.status.data, backgroundColor: D.status.warna, borderWidth: 3, borderColor: '#fff', hoverOffset: 10 }] },
            options: { maintainAspectRatio: false, cutout: '66%', animation: { animateRotate: true, animateScale: true }, plugins: { legend: { position: 'bottom', labels: { usePointStyle: true } } } }
        });
    }

    // terlaris
    if (!D.terlaris.data.length || total(D.terlaris.data) === 0) { kosong('cTerlaris'); } else {
        new Chart(document.getElementById('cTerlaris'), {
            type: 'bar',
            data: { labels: D.terlaris.label, datasets: [{ label: 'Dipesan', data: D.terlaris.data, backgroundColor: palet, borderRadius: 8 }] },
            options: { indexAxis: 'y', maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f0f2f6' } }, y: { grid: { display: false } } } }
        });
    }

    // kategori
    if (!D.kategori.data.length || total(D.kategori.data) === 0) { kosong('cKategori'); } else {
        new Chart(document.getElementById('cKategori'), {
            type: 'polarArea',
            data: { labels: D.kategori.label, datasets: [{ data: D.kategori.data, backgroundColor: palet.map(function (c) { return c + 'cc'; }), borderWidth: 0 }] },
            options: { maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { usePointStyle: true } } }, scales: { r: { ticks: { display: false }, grid: { color: '#eef1f6' } } } }
        });
    }
})();
</script>
@endpush
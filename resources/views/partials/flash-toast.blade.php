@if (session('toast'))
    @php($t = session('toast'))
    <div id="flash-toast" class="flash-toast flash-{{ $t['type'] ?? 'info' }}" role="alert">
        <span>{{ $t['message'] ?? '' }}</span>
        <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup">&times;</button>
    </div>
    <style>
        .flash-toast{position:fixed;top:20px;right:20px;z-index:99999;max-width:360px;padding:14px 16px;border-radius:10px;color:#fff;font-size:14px;line-height:1.4;box-shadow:0 8px 24px rgba(0,0,0,.2);display:flex;gap:12px;align-items:center;animation:flashIn .3s ease}
        .flash-toast button{background:transparent;border:0;color:#fff;font-size:20px;line-height:1;cursor:pointer;padding:0}
        .flash-success{background:#16a34a}
        .flash-error{background:#dc2626}
        .flash-info{background:#2563eb}
        @keyframes flashIn{from{opacity:0;transform:translateY(-10px)}to{opacity:1;transform:translateY(0)}}
    </style>
    <script>
        setTimeout(function () {
            var e = document.getElementById('flash-toast');
            if (e) { e.style.transition = 'opacity .4s'; e.style.opacity = '0'; setTimeout(function () { e.remove(); }, 400); }
        }, 5000);
    </script>
@endif
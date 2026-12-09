{{--
  Widget live chat customer (memakai public/js/livechat.js yang sama dengan admin).
  Bisa dipakai tamu (belum login) maupun customer (role 2).
  Pasang di layout frontend, tepat sebelum     <script src="{{ asset('js/scroll-reveal.js') }}"></script>
</body>:
      @include('frontend.partials.livechat-widget')
--}}
@if (!auth()->check() || (string) (auth()->user()->role ?? '') === '2')

<link rel="stylesheet" href="{{ asset('css/livechat.css') }}">

{{-- Perkecil widget chat di HP (override livechat.css; ubah angka di bawah kalau mau lebih kecil/besar) --}}
<style>
@media (max-width: 767px) {
    #lcw .lcw-panel {
        top: auto !important;
        left: auto !important;
        right: 12px !important;
        bottom: 72px !important;
        width: min(290px, calc(100vw - 24px)) !important;
        height: min(360px, 50vh) !important;
        max-width: calc(100vw - 24px) !important;
        max-height: calc(100vh - 96px) !important;
        border-radius: 14px !important;
    }

    #lcw .lcw-fab {
        width: 46px !important;
        height: 46px !important;
        right: 12px !important;
        bottom: 16px !important;
    }

    #lcw .lcw-fab svg {
        width: 22px !important;
        height: 22px !important;
    }
}
</style>

@guest
{{-- guest-final --}}
<script>
(function () {
    function terapkan() {
        var comp = document.querySelector('#lcwRoot [data-lc="composer"]');
        if (!comp) return;

        comp.querySelectorAll('input[type=file]').forEach(function (f) { f.disabled = true; });

        var els = Array.prototype.slice.call(comp.querySelectorAll('button, label, a, [role=button]'));
        var emoji = els.find(function (b) {
            var t = ((typeof b.className === 'string' ? b.className : '') + ' ' + b.id + ' ' + (b.title || '') + ' ' + (b.getAttribute('aria-label') || '')).toLowerCase();
            return /emoji|smile/.test(t) || b.textContent.indexOf('\u{1F60A}') !== -1;
        });
        if (!emoji) return;

        // semua tombol yang letaknya sebelum emoji (= klip) disembunyikan
        els.forEach(function (b) {
            if (b === emoji || b.contains(emoji) || emoji.contains(b)) return;
            if (b.compareDocumentPosition(emoji) & Node.DOCUMENT_POSITION_FOLLOWING) {
                b.style.setProperty('display', 'none', 'important');
            }
        });
    }
    document.addEventListener('DOMContentLoaded', function () {
        terapkan();
        new MutationObserver(terapkan).observe(document.body, { childList: true, subtree: true });
    });
})();
</script>
@endguest

@guest
{{-- guest-emoji-rapih --}}
<script>
(function () {
    function rapikan() {
        var comp = document.querySelector('#lcwRoot [data-lc="composer"]');
        if (!comp) return;
        var box = comp.querySelector('textarea, input[type=text], input:not([type])');
        if (!box || !box.offsetHeight) return;

        var els = Array.prototype.slice.call(comp.querySelectorAll('button, label, [role=button]'));
        var emoji = els.find(function (b) {
            var t = ((typeof b.className === 'string' ? b.className : '') + ' ' + b.id + ' ' + (b.title || '') + ' ' + (b.getAttribute('aria-label') || '')).toLowerCase();
            return /emoji|smile/.test(t) || b.textContent.indexOf('\u{1F60A}') !== -1;
        });
        if (!emoji || !emoji.offsetHeight) return;

        emoji.style.transform = '';
        var rb = box.getBoundingClientRect();
        var re = emoji.getBoundingClientRect();
        var selisih = (rb.top + rb.height / 2) - (re.top + re.height / 2);
        if (Math.abs(selisih) > 1) emoji.style.transform = 'translateY(' + selisih.toFixed(1) + 'px)';
    }
    document.addEventListener('DOMContentLoaded', function () {
        rapikan();
        setTimeout(rapikan, 300);
        setTimeout(rapikan, 1200);
        window.addEventListener('resize', rapikan);
        document.addEventListener('input', rapikan, true);
        document.addEventListener('click', function () { setTimeout(rapikan, 50); }, true);
    });
})();
</script>
@endguest

<div id="lcw">
    <button type="button" class="lcw-fab" id="lcwFab" aria-label="Buka chat dengan admin">
        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path
                d="M4 4h12a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H9l-4 3.5V15H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2zm16 5h-1.5v4A3.5 3.5 0 0 1 15 16.5H10.5l.9.8a2 2 0 0 0 1.3.5H17l3.5 3v-3H20a2 2 0 0 0 2-2v-5a2 2 0 0 0-2-2z" />
        </svg>
        <span class="lcw-badge" id="lcwBadge" hidden>0</span>
    </button>

    <div class="lcw-panel" id="lcwPanel" hidden>
        <div class="lcw-head">
            <div>
                <div class="lcw-title" id="lcwTitle">Chat dengan Admin</div>
                <div class="lcw-sub" id="lcwPresence"><i class="dot"></i><span>Offline</span></div>
            </div>
            <button type="button" class="lcw-close" id="lcwClose" aria-label="Tutup chat">✕</button>
        </div>
        <div class="lc" id="lcwRoot">
            <div data-lc="list" class="lc-list"></div>
            <div data-lc="composer" class="lc-composer"></div>
        </div>
    </div>
</div>

<script src="{{ asset('js/livechat.js') }}"></script>
<script>
(function() {
    var U = {
        msgs: @json(route('livechat.messages')),
        send: @json(route('livechat.send')),
        products: @json(route('livechat.products')),
        edit: @json(route('livechat.edit', '__ID__')),
        del: @json(route('livechat.delete', '__ID__')),
        confirm: @json(route('livechat.customer.confirm-address', '__ID__')),
        cancel: @json(route('livechat.customer.cancel-order', '__ID__'))
    };

    // ===== Token tamu (disimpan di browser, dipakai server untuk mengenali tamu) =====
    function makeToken() {
        if (window.crypto && crypto.randomUUID) return crypto.randomUUID();
        return 'g' + Date.now().toString(36) + Math.random().toString(36).slice(2, 12);
    }

    var GUEST = '';
    try {
        GUEST = localStorage.getItem('lc_guest_token') || '';
        if (!GUEST) {
            GUEST = makeToken();
            localStorage.setItem('lc_guest_token', GUEST);
        }
    } catch (e) {
        GUEST = makeToken(); // localStorage diblokir: token hanya berlaku selama halaman terbuka
    }

    // tambahkan ?guest=... ke URL (aman untuk URL yang sudah punya query)
    function withGuest(url) {
        return url + (url.indexOf('?') === -1 ? '?' : '&') + 'guest=' + encodeURIComponent(GUEST);
    }

    var fab = document.getElementById('lcwFab'),
        panel = document.getElementById('lcwPanel'),
        badge = document.getElementById('lcwBadge'),
        pres = document.getElementById('lcwPresence'),
        open = false;

    function ago(s) {
        if (s == null) return 'Offline';
        if (s < 60) return 'Terakhir aktif baru saja';
        if (s < 3600) return 'Terakhir aktif ' + Math.floor(s / 60) + ' menit lalu';
        if (s < 86400) return 'Terakhir aktif ' + Math.floor(s / 3600) + ' jam lalu';
        return 'Terakhir aktif beberapa hari lalu';
    }

    var core = LiveChat.create({
        mode: 'customer',
        root: document.getElementById('lcwRoot'),
        csrf: @json(csrf_token()),
        interval: function() {
            return open ? 2000 : 6000;
        },
        urls: {
            messages: function(after) {
                return withGuest(U.msgs + '?after=' + after + '&open=' + (open ? 1 : 0));
            },
            send: function() {
                return withGuest(U.send);
            },
            @auth
products: function(q) {
                return withGuest(U.products + '?q=' + encodeURIComponent(q || ''));
            },
@endauth
            edit: function(id) {
                return withGuest(U.edit.replace('__ID__', id));
            },
            del: function(id) {
                return withGuest(U.del.replace('__ID__', id));
            },
            confirm: function(id) {
                return withGuest(U.confirm.replace('__ID__', id));
            },
            shop: @json(url('/beranda')),
            cancel: function(id) {
                return withGuest(U.cancel.replace('__ID__', id));
            }
        },
        onPoll: function(j) {
            var n = open ? 0 : (j.unread || 0);
            badge.hidden = n < 1;
            badge.textContent = n > 99 ? '99+' : n;

            if (j.admin) {
                document.getElementById('lcwTitle').textContent = j.admin.name || 'Chat dengan Admin';
                pres.classList.toggle('online', !!j.admin.online);
                pres.querySelector('span').textContent = j.admin.online ? 'Online' : ago(j.admin
                    .seconds_ago);
            }
        }
    });
    core.start();

    function toggle(show) {
        open = show;
        panel.hidden = !show;
        if (show) {
            badge.hidden = true;
            core.kick(); // langsung tandai pesan admin sebagai dibaca
            core.scrollBottom();
            core.focus();
        }
    }
    fab.addEventListener('click', function() {
        toggle(panel.hidden);
    });
    document.getElementById('lcwClose').addEventListener('click', function() {
        toggle(false);
    });
})();
</script>
@endif



@auth
<!-- ===== CHAT: foto, kamera, video (Dokumen/Audio dihapus) ===== -->
<style>
#kamOverlay{position:fixed;inset:0;z-index:100001;background:rgba(0,0,0,.8);display:flex;align-items:center;justify-content:center}
#kamBox{background:#1e1e1e;border-radius:12px;padding:14px;max-width:92vw;text-align:center}
#kamBox video{width:100%;max-width:480px;border-radius:8px;background:#000}
#kamBox button{margin:10px 6px 0;padding:9px 18px;border:0;border-radius:8px;font-weight:700;cursor:pointer}
#kamAmbil{background:#F8694A;color:#fff}
#kamBatal{background:#ddd;color:#222}
</style>
<script>
(function() {
    var HAPUS = ['dokumen', 'audio'];
    var MAKS_VIDEO_MB = 25;
    var mode = null; // 'foto' | 'video' | 'kamera'

    function barisOpsi(el) {
        while (el && el.parentElement && el !== document.body) {
            var t = el.parentElement.textContent.toLowerCase();
            if (t.indexOf('foto') !== -1 && t.indexOf('kamera') !== -1) return el;
            el = el.parentElement;
        }
        return null;
    }

    function itemPersis(label) {
        var w = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT), n;
        while ((n = w.nextNode())) {
            if (n.nodeValue.trim().toLowerCase() !== label) continue;
            if (n.parentElement.closest('script, style')) continue;
            var it = barisOpsi(n.parentElement);
            if (it) return it;
        }
        return null;
    }

    function sembunyikan() {
        HAPUS.forEach(function(l) {
            var it = itemPersis(l);
            if (it) it.style.setProperty('display', 'none', 'important');
        });
    }

    function tambahVideo() {
        return; /* dinonaktifkan: bar ungu muncul di halaman lain */
        if (document.querySelector('[data-opsi-video]')) return;
        var foto = itemPersis('foto');
        if (!foto) return;
        var klon = foto.cloneNode(true);
        klon.setAttribute('data-opsi-video', '1');
        // ganti label
        var w = document.createTreeWalker(klon, NodeFilter.SHOW_TEXT), n;
        while ((n = w.nextNode())) {
            if (n.nodeValue.trim().toLowerCase() === 'foto') n.nodeValue = n.nodeValue.replace(/foto/i, 'Video');
        }
        // pasang dulu supaya style bisa dihitung, lalu cari lingkaran ikon
        foto.parentElement.insertBefore(klon, foto.nextSibling);
        var bulat = null, semua = klon.querySelectorAll('*');
        for (var i = 0; i < semua.length; i++) {
            var cs = getComputedStyle(semua[i]);
            var r = semua[i].getBoundingClientRect();
            var bulatBentuk = parseFloat(cs.borderTopLeftRadius) >= r.width / 2 - 1 || cs.borderTopLeftRadius.indexOf('%') !== -1;
            var adaWarna = cs.backgroundColor !== 'rgba(0, 0, 0, 0)' && cs.backgroundColor !== 'transparent';
            if (r.width > 30 && Math.abs(r.width - r.height) < 4 && bulatBentuk && adaWarna) { bulat = semua[i]; break; }
        }
        if (!bulat) bulat = klon.firstElementChild;
        if (bulat) {
            bulat.innerHTML = '<span style="font-size:26px;line-height:1">🎬</span>';
            bulat.style.setProperty('background', '#7e57c2', 'important');
            bulat.style.setProperty('background-image', 'none', 'important');
            bulat.style.display = 'flex';
            bulat.style.alignItems = 'center';
            bulat.style.justifyContent = 'center';
        }
    }

    function rapikan() { sembunyikan(); tambahVideo(); }
    document.addEventListener('DOMContentLoaded', rapikan);
    new MutationObserver(rapikan).observe(document.body, { childList: true, subtree: true });
    rapikan();

    function inputFile() {
        var list = document.querySelectorAll('input[type=file]');
        for (var i = 0; i < list.length; i++) {
            if ((list[i].accept || '').indexOf('image') !== -1) return list[i];
        }
        return list[0] || null;
    }

    function kirim(input, file) {
        var dt = new DataTransfer();
        dt.items.add(file);
        input.files = dt.files;
        input.dispatchEvent(new Event('change', { bubbles: true }));
    }

    function pilih(jenis, capture) {
        var input = inputFile();
        if (!input) { alert('Input file chat tidak ditemukan.'); return; }
        mode = jenis;
        input.accept = (jenis === 'video') ? 'video/mp4,.mp4' : 'image/jpeg,.jpg,.jpeg';
        if (capture) input.setAttribute('capture', 'environment'); else input.removeAttribute('capture');
        input.value = '';
        input.click();
    }

    function bukaKamera() {
        var input = inputFile();
        if (!input) { alert('Input file chat tidak ditemukan.'); return; }
        if (!(navigator.mediaDevices && navigator.mediaDevices.getUserMedia)) { pilih('kamera', true); return; }
        navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: false })
            .then(function(stream) {
                var ov = document.createElement('div');
                ov.id = 'kamOverlay';
                ov.innerHTML = '<div id="kamBox"><video autoplay playsinline muted></video><br>' +
                    '<button id="kamAmbil" type="button">Ambil Foto</button>' +
                    '<button id="kamBatal" type="button">Batal</button></div>';
                document.body.appendChild(ov);
                var v = ov.querySelector('video');
                v.srcObject = stream;
                function tutup() { stream.getTracks().forEach(function(t) { t.stop(); }); ov.remove(); }
                ov.querySelector('#kamBatal').onclick = tutup;
                ov.querySelector('#kamAmbil').onclick = function() {
                    var c = document.createElement('canvas');
                    c.width = v.videoWidth; c.height = v.videoHeight;
                    c.getContext('2d').drawImage(v, 0, 0);
                    c.toBlob(function(blob) {
                        tutup();
                        if (!blob) return;
                        mode = 'kamera';
                        kirim(input, new File([blob], 'kamera-' + Date.now() + '.jpg', { type: 'image/jpeg' }));
                    }, 'image/jpeg', 0.9);
                };
            })
            .catch(function() { pilih('kamera', true); });
    }

    // validasi jenis file sesuai opsi yang ditekan
    document.addEventListener('change', function(e) {
        var t = e.target;
        if (!t || t.type !== 'file' || !t.files || !t.files.length) return;
        var wajib = (mode === 'video') ? 'video/' : 'image/';
        for (var i = 0; i < t.files.length; i++) {
            var f = t.files[i];
            if (f.type.indexOf(wajib) !== 0) {
                e.stopImmediatePropagation();
                t.value = '';
                alert(mode === 'video' ? 'Hanya video yang boleh dikirim lewat opsi Video.' : 'Hanya foto yang boleh dikirim lewat opsi Foto/Kamera.');
                return;
            }
            if (mode === 'video' && f.size > MAKS_VIDEO_MB * 1024 * 1024) {
                e.stopImmediatePropagation();
                t.value = '';
                alert('Ukuran video maksimal ' + MAKS_VIDEO_MB + ' MB.');
                return;
            }
        }
    }, true);

    // cegat klik Foto, Kamera, Video
    document.addEventListener('click', function(e) {
        var el = e.target;
        for (var i = 0; i < 6 && el && el !== document.body; i++, el = el.parentElement) {
            var t = el.textContent.trim().toLowerCase();
            if (t.length > 10) return;
            if (t === 'kamera' || t === 'foto' || t === 'video') {
                if (!barisOpsi(el)) return;
                e.preventDefault();
                e.stopImmediatePropagation();
                if (t === 'kamera') bukaKamera();
                else if (t === 'video') pilih('video', false);
                else pilih('foto', false);
                return;
            }
        }
    }, true);
})();
</script>
<!-- ===== END FOTO KAMERA VIDEO ===== -->
@endauth

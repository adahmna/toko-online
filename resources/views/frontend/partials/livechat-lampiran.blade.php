{{-- Tambalan menu lampiran: Foto, Video, Kamera (Dokumen/Audio disembunyikan). Dipakai di admin. --}}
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

(function () {
    'use strict';
    var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* 1. Ripple pada tombol */
    document.addEventListener('click', function (e) {
        if (reduce) return;
        var btn = e.target.closest ? e.target.closest('.btn, .primary-btn, .main-btn') : null;
        if (!btn || btn.tagName === 'INPUT' || btn.disabled || btn.classList.contains('disabled')) return;
        var pos = getComputedStyle(btn).position;
        if (pos !== 'static' && pos !== 'relative') return;
        btn.classList.add('anim-ripple-host');
        var r = btn.getBoundingClientRect();
        var size = Math.max(r.width, r.height) * 2;
        var x = e.detail === 0 ? r.width / 2 : e.clientX - r.left;
        var y = e.detail === 0 ? r.height / 2 : e.clientY - r.top;
        var s = document.createElement('span');
        s.className = 'anim-ripple';
        s.style.width = s.style.height = size + 'px';
        s.style.left = (x - size / 2) + 'px';
        s.style.top = (y - size / 2) + 'px';
        btn.appendChild(s);
        setTimeout(function () { if (s.parentNode) s.parentNode.removeChild(s); }, 650);
    });

    /* 2. Ikon keranjang membesar sebentar (bisa dipanggil manual: animBump('.header-cart .header-btns-icon')) */
    window.animBump = function (selector) {
        if (reduce) return;
        var el = document.querySelector(selector);
        if (!el) return;
        el.classList.remove('anim-bump');
        void el.offsetWidth;
        el.classList.add('anim-bump');
    };
    document.addEventListener('click', function (e) {
        var t = e.target.closest ? e.target.closest('.add-to-cart-btn, [class*="add-to-cart"]') : null;
        if (t) window.animBump('.header-cart .header-btns-icon');
    });

    /* 3. Gambar fade-in saat selesai dimuat */
    function fadeImg(img) {
        if (img.complete || img.classList.contains('anim-fade')) return;
        img.classList.add('anim-fade');
        var show = function () { img.classList.add('anim-loaded'); };
        img.addEventListener('load', show, { once: true });
        img.addEventListener('error', show, { once: true });
        setTimeout(show, 4000);
    }
    if (!reduce) {
        document.querySelectorAll('#main img, #aside img, .page-wrapper img').forEach(fadeImg);
    }

    /* 4. Tombol kembali ke atas (frontend: scroll window, admin HP: scroll .page-wrapper) */
    var topBtn = document.createElement('button');
    topBtn.id = 'animToTop';
    topBtn.type = 'button';
    topBtn.setAttribute('aria-label', 'Kembali ke atas');
    topBtn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"></polyline></svg>';
    document.body.appendChild(topBtn);

    function cek() {
        var w = document.querySelector('.page-wrapper');
        var y = Math.max(window.pageYOffset || 0, w ? w.scrollTop : 0);
        topBtn.classList.toggle('show', y > 400);
    }
    document.addEventListener('scroll', cek, { capture: true, passive: true });
    topBtn.addEventListener('click', function () {
        var w = document.querySelector('.page-wrapper');
        var opt = { top: 0, behavior: reduce ? 'auto' : 'smooth' };
        window.scrollTo(opt);
        if (w && w.scrollTo) w.scrollTo(opt);
    });
    cek();
})();
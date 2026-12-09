(function () {
    if (!('IntersectionObserver' in window)) return;
    if (window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    // ---------- CSS ----------
    var css = document.createElement('style');
    css.textContent =
        '.sr-hide{opacity:0 !important;transform:translate3d(0,48px,0) !important;}' +
        '.sr-hide.sr-in{opacity:1 !important;transform:none !important;' +
        'transition:opacity .7s cubic-bezier(.22,1,.36,1),transform .7s cubic-bezier(.22,1,.36,1) !important;' +
        'transition-delay:var(--sr-d,0ms) !important;}';
    document.head.appendChild(css);

    // ---------- Area yang ditelusuri ----------
    var isBackend = !!document.getElementById('main-wrapper');
    var ROOT_SEL = isBackend ? '.page-wrapper .container-fluid' : '#aside, #main, #footer';

    // Tidak boleh dianimasikan (slider, dropdown, modal, chat, header, dll)
    var SKIP = '.slick-slider, .slick-list, .dropdown-menu, .custom-menu, .notif-dropdown, .modal, .modal-backdrop, ' +
               '.swal2-container, #pageLoader, .preloader, header, nav, .page-titles, ' +
               '[id*="livechat" i], [class*="livechat" i]';
    var SKIP_TAG = /^(SCRIPT|STYLE|LINK|META|BR|HR|NOSCRIPT|TEMPLATE|TR|TD|TH|THEAD|TBODY|TFOOT|LI|OPTION)$/;

    // ---------- Observer ----------
    var io = new IntersectionObserver(function (entries) {
        var batch = entries.filter(function (e) { return e.isIntersecting; });
        batch.sort(function (a, b) {
            return a.boundingClientRect.top - b.boundingClientRect.top ||
                   a.boundingClientRect.left - b.boundingClientRect.left;
        });
        batch.forEach(function (entry, i) {
            var el = entry.target;
            io.unobserve(el);
            el.style.setProperty('--sr-d', Math.min(i * 90, 360) + 'ms');
            void el.offsetWidth;
            el.classList.add('sr-in');

            var done = false;
            function bersihkan() {
                if (done) return;
                done = true;
                el.classList.remove('sr-hide', 'sr-in');
                el.style.removeProperty('--sr-d');
            }
            el.addEventListener('transitionend', function (ev) {
                if (ev.target === el && ev.propertyName === 'transform') bersihkan();
            });
            setTimeout(bersihkan, 1500); // failsafe
        });
    }, { threshold: 0, rootMargin: '0px 0px -6% 0px' });

    function mark(el) {
        if (el.dataset.sr) return;
        el.dataset.sr = '1';
        el.classList.add('sr-hide');
        io.observe(el);
    }

    // ---------- Telusuri otomatis ----------
    // Pembungkus layout (row, container, elemen tinggi, elemen yang menyentuh tepi bawah layar)
    // ditelusuri ke dalam. Blok yang berada di bawah layar dianimasikan.
    function walk(el, depth) {
        if (depth > 10) return;
        var vh = window.innerHeight;

        Array.prototype.forEach.call(el.children, function (c) {
            if (c.dataset.sr || SKIP_TAG.test(c.tagName) || c.matches(SKIP)) return;

            var cs = getComputedStyle(c);
            if (cs.display === 'none' || cs.display === 'inline' ||
                cs.position === 'fixed' || cs.position === 'sticky') return;

            var r = c.getBoundingClientRect();
            if (r.height < 4) return;

            var pembungkus = c.matches('.row, .container, .container-fluid, .clearfix');
            var menyentuhBawah = r.top < vh && r.bottom > vh;
            var tinggi = r.height > vh * 1.2;

            if (pembungkus || menyentuhBawah || tinggi) {
                if (c.children.length) walk(c, depth + 1);
                else if (r.top >= vh) mark(c);
                return;
            }

            if (r.top < vh) return; // sudah kelihatan / sudah terlewat
            mark(c);
        });
    }

    function scan() {
        var roots = document.querySelectorAll(ROOT_SEL);
        if (roots.length) {
            Array.prototype.forEach.call(roots, function (r) { walk(r, 0); });
        } else {
            walk(document.body, 0); // halaman tanpa layout utama (login, dll)
        }
    }

    function init() {
        scan();
        window.addEventListener('load', function () { setTimeout(scan, 200); });
        var t;
        new MutationObserver(function () {
            clearTimeout(t);
            t = setTimeout(scan, 150);
        }).observe(document.body, { childList: true, subtree: true });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
// Juricorp Villanueva: interacciones del sitio (sin dependencias)
(function () {
    var header = document.getElementById('site-header');
    var toggle = document.getElementById('nav-toggle');
    var nav = document.getElementById('main-nav');

    // Encabezado: fondo sólido al hacer scroll
    function onScroll() {
        if (header) header.classList.toggle('scrolled', window.scrollY > 40);
    }
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    // Menú móvil
    function setMenu(open) {
        if (!header || !toggle) return;
        // El menú móvil empieza justo debajo de la cabecera (la barra superior puede verse o no).
        if (open) document.documentElement.style.setProperty('--nav-top', header.getBoundingClientRect().bottom + 'px');
        document.body.style.overflow = open ? 'hidden' : '';
        header.classList.toggle('menu-open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');
    }
    toggle && toggle.addEventListener('click', function () {
        setMenu(!header.classList.contains('menu-open'));
    });
    nav && nav.querySelectorAll('a').forEach(function (a) {
        a.addEventListener('click', function () { setMenu(false); });
    });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setMenu(false); });

    // Animación de aparición al hacer scroll
    var items = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        items.forEach(function (el) { io.observe(el); });
    } else {
        items.forEach(function (el) { el.classList.add('visible'); });
    }

    // Burbuja de WhatsApp: aparece unos segundos después de cargar
    var wa = document.querySelector('.wa-float');
    if (wa) {
        setTimeout(function () { wa.classList.add('show-bubble'); }, 2500);
        setTimeout(function () { wa.classList.remove('show-bubble'); }, 9000);
    }

    // ---------- Galerías: carrusel + miniaturas + visor a pantalla completa ----------
    var lightbox = null;
    function getLightbox() {
        if (lightbox) return lightbox;
        lightbox = document.createElement('div');
        lightbox.className = 'lightbox';
        lightbox.setAttribute('role', 'dialog');
        lightbox.setAttribute('aria-modal', 'true');
        lightbox.innerHTML =
            '<img alt="">' +
            '<button type="button" class="lb-close" aria-label="Cerrar">&#10005;</button>' +
            '<button type="button" class="lb-prev" aria-label="Anterior">&#10094;</button>' +
            '<button type="button" class="lb-next" aria-label="Siguiente">&#10095;</button>' +
            '<span class="lb-count"></span>';
        document.body.appendChild(lightbox);
        lightbox.addEventListener('click', function (e) { if (e.target === lightbox) closeLightbox(); });
        lightbox.querySelector('.lb-close').addEventListener('click', closeLightbox);
        lightbox.querySelector('.lb-prev').addEventListener('click', function () { lightbox._gallery.go(-1, true); });
        lightbox.querySelector('.lb-next').addEventListener('click', function () { lightbox._gallery.go(1, true); });
        return lightbox;
    }
    function updateLightbox(g) {
        var lb = getLightbox();
        lb.querySelector('img').src = g.urls[g.index];
        lb.querySelector('.lb-count').textContent = (g.index + 1) + ' / ' + g.urls.length;
    }
    function openLightbox(g) {
        var lb = getLightbox();
        lb._gallery = g;
        updateLightbox(g);
        lb.classList.add('open');
        document.body.style.overflow = 'hidden';
    }
    var isEditing = document.documentElement.classList.contains('editing');

    // Mosaico: cada foto abre el visor
    document.querySelectorAll('[data-gallery][data-variant="grid"]').forEach(function (root) {
        var tiles = root.querySelectorAll('.gallery-tile');
        if (!tiles.length) return;
        var g = { index: 0, urls: Array.prototype.map.call(tiles, function (t) { return t.dataset.src; }) };
        g.go = function (step) { g.index = (g.index + step + g.urls.length) % g.urls.length; updateLightbox(g); };
        tiles.forEach(function (t, n) {
            t.addEventListener('click', function (e) {
                if (isEditing || e.target.closest('.ie-gallery-remove')) return;
                g.index = n;
                openLightbox(g);
            });
        });
    });
    function closeLightbox() {
        if (!lightbox) return;
        lightbox.classList.remove('open');
        document.body.style.overflow = '';
    }

    document.querySelectorAll('[data-gallery][data-variant="carousel"]').forEach(function (root) {
        var slides = root.querySelectorAll('.gallery-slide');
        var thumbs = root.querySelectorAll('.gallery-thumb');
        var counter = root.querySelector('.gallery-counter b');
        if (!slides.length) return;

        var g = { slides: slides, index: 0, urls: Array.prototype.map.call(slides, function (s) { return s.dataset.src; }) };
        g.show = function (i) {
            g.index = (i + slides.length) % slides.length;
            slides.forEach(function (s, n) { s.classList.toggle('is-active', n === g.index); });
            thumbs.forEach(function (t, n) { t.classList.toggle('is-active', n === g.index); });
            if (counter) counter.textContent = g.index + 1;
            var active = thumbs[g.index];
            if (active && active.parentElement) {
                var bar = active.parentElement;
                bar.scrollTo({ left: active.offsetLeft - bar.clientWidth / 2 + active.clientWidth / 2, behavior: 'smooth' });
            }
            if (lightbox && lightbox.classList.contains('open') && lightbox._gallery === g) updateLightbox(g);
        };
        g.go = function (step) { g.show(g.index + step); };

        var prev = root.querySelector('.gallery-nav.prev');
        var next = root.querySelector('.gallery-nav.next');
        prev && prev.addEventListener('click', function () { g.go(-1); });
        next && next.addEventListener('click', function () { g.go(1); });
        thumbs.forEach(function (t, n) {
            t.addEventListener('click', function (e) {
                if (e.target.closest('.ie-gallery-remove')) return;
                g.show(n);
            });
        });

        function openLb() { openLightbox(g); }
        var expand = root.querySelector('.gallery-expand');
        expand && expand.addEventListener('click', openLb);
        if (!isEditing) {
            slides.forEach(function (s) { s.addEventListener('click', openLb); s.style.cursor = 'zoom-in'; });
        }

        // Deslizar con el dedo
        var startX = null;
        var stage = root.querySelector('.gallery-stage');
        stage.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; }, { passive: true });
        stage.addEventListener('touchend', function (e) {
            if (startX === null) return;
            var dx = e.changedTouches[0].clientX - startX;
            if (Math.abs(dx) > 40) g.go(dx < 0 ? 1 : -1);
            startX = null;
        });
    });

    document.addEventListener('keydown', function (e) {
        if (!lightbox || !lightbox.classList.contains('open')) return;
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowLeft') lightbox._gallery.go(-1);
        if (e.key === 'ArrowRight') lightbox._gallery.go(1);
    });

    // ---------- Videos con botón de reproducir ----------
    document.querySelectorAll('.video-play').forEach(function (btn) {
        var frame = btn.closest('.video-frame');
        var video = frame && frame.querySelector('video');
        if (!video) return;
        btn.addEventListener('click', function () { video.play(); });
        video.addEventListener('play', function () { frame.classList.add('is-playing'); });
    });

    // ---------- Pestañas internas: resalta la sección visible ----------
    var tabLinks = document.querySelectorAll('.page-tabs a[href^="#"]');
    if (tabLinks.length && 'IntersectionObserver' in window) {
        var tabMap = {};
        tabLinks.forEach(function (a) {
            var target = document.querySelector(a.getAttribute('href'));
            if (target) tabMap[target.id] = a;
        });
        var spy = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting && tabMap[entry.target.id]) {
                    tabLinks.forEach(function (a) { a.classList.remove('active'); });
                    tabMap[entry.target.id].classList.add('active');
                }
            });
        }, { rootMargin: '-45% 0px -50% 0px' });
        Object.keys(tabMap).forEach(function (id) { spy.observe(document.getElementById(id)); });
    }

    // El video no se reproduce si el usuario prefiere menos movimiento
    var video = document.querySelector('.hero video');
    if (video && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        video.removeAttribute('autoplay');
        video.pause();
    }
})();

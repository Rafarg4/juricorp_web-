// Modo edición sobre la página — solo se carga para usuarios del panel con ?editar=1
(function () {
    var token = document.querySelector('meta[name="csrf-token"]').content;
    var endpoint = document.querySelector('meta[name="inline-endpoint"]').content;
    var statusEl = document.getElementById('ie-status');
    var SINGLE_LINE = ['text', 'email', 'url'];

    // ---------- Utilidades ----------
    function setStatus(text, type) {
        if (!statusEl) return;
        statusEl.textContent = text;
        statusEl.className = 'ie-status' + (type ? ' is-' + type : '');
        clearTimeout(setStatus.t);
        if (type === 'ok') setStatus.t = setTimeout(function () { statusEl.textContent = ''; statusEl.className = 'ie-status'; }, 2500);
    }

    function toast(message, type) {
        var el = document.createElement('div');
        el.className = 'ie-toast' + (type === 'error' ? ' is-error' : '');
        el.textContent = message;
        document.body.appendChild(el);
        requestAnimationFrame(function () { el.classList.add('show'); });
        setTimeout(function () { el.classList.remove('show'); setTimeout(function () { el.remove(); }, 300); }, type === 'error' ? 5000 : 2200);
    }

    function save(key, payload) {
        var body = new FormData();
        Object.keys(payload).forEach(function (k) { body.append(k, payload[k]); });
        setStatus('Guardando…', 'saving');

        return fetch(endpoint.replace('__KEY__', encodeURIComponent(key)), {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
            body: body,
            credentials: 'same-origin'
        }).then(function (res) {
            return res.json().catch(function () { return {}; }).then(function (json) {
                if (!res.ok) {
                    var msg = (json.errors && Object.values(json.errors)[0][0]) || json.message || 'No se pudo guardar.';
                    if (res.status === 413) msg = 'El archivo es demasiado grande para el servidor.';
                    if (res.status === 419) msg = 'La sesión expiró. Recarga la página.';
                    throw new Error(msg);
                }
                setStatus('✓ Guardado', 'ok');
                return json;
            });
        }).catch(function (err) {
            setStatus('Error al guardar', 'error');
            toast(err.message, 'error');
            throw err;
        });
    }

    // ---------- Ventana para editar listas y enlaces ----------
    function openModal(opts) {
        var overlay = document.createElement('div');
        overlay.className = 'ie-modal-overlay';
        overlay.innerHTML =
            '<div class="ie-modal" role="dialog" aria-modal="true">' +
            '<h3></h3><p class="ie-modal-help"></p>' +
            (opts.multiline ? '<textarea rows="6"></textarea>' : '<input type="text">') +
            '<div class="ie-modal-actions"><button type="button" class="ie-btn" data-cancel>Cancelar</button>' +
            '<button type="button" class="ie-btn ie-btn-primary" data-ok>Guardar</button></div></div>';
        overlay.querySelector('h3').textContent = opts.title;
        overlay.querySelector('.ie-modal-help').textContent = opts.help || '';
        var field = overlay.querySelector('textarea, input');
        field.value = opts.value || '';
        document.body.appendChild(overlay);
        field.focus();

        function close() { overlay.remove(); document.removeEventListener('keydown', onKey); }
        function ok() { var v = field.value; close(); opts.onSave(v); }
        function onKey(e) {
            if (e.key === 'Escape') close();
            if (e.key === 'Enter' && !opts.multiline) { e.preventDefault(); ok(); }
        }
        overlay.querySelector('[data-cancel]').addEventListener('click', close);
        overlay.querySelector('[data-ok]').addEventListener('click', ok);
        overlay.addEventListener('click', function (e) { if (e.target === overlay) close(); });
        document.addEventListener('keydown', onKey);
    }

    // ---------- Textos editables en el lugar ----------
    document.querySelectorAll('[data-edit]:not([data-modal])').forEach(function (el) {
        var type = el.dataset.type;
        if (['image', 'video', 'file', 'gallery'].indexOf(type) !== -1) return;

        try { el.contentEditable = 'plaintext-only'; } catch (e) { el.contentEditable = 'true'; }
        if (el.contentEditable !== 'plaintext-only') el.contentEditable = 'true';
        el.setAttribute('spellcheck', 'true');
        el.title = 'Clic para editar: ' + el.dataset.label;

        var original = el.innerText.trim();

        el.addEventListener('focus', function () { original = el.innerText.trim(); });

        el.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && SINGLE_LINE.indexOf(type) !== -1) { e.preventDefault(); el.blur(); }
            if (e.key === 'Escape') { el.innerText = original; el.blur(); }
        });

        // Pegar siempre como texto plano
        el.addEventListener('paste', function (e) {
            e.preventDefault();
            var text = (e.clipboardData || window.clipboardData).getData('text/plain');
            if (SINGLE_LINE.indexOf(type) !== -1) text = text.replace(/\s*\n\s*/g, ' ');
            document.execCommand('insertText', false, text);
        });

        el.addEventListener('blur', function () {
            var value = el.innerText.trim();
            if (value === original) return;
            el.classList.add('ie-saving');
            save(el.dataset.edit, { value: value })
                .then(function () {
                    original = value;
                    // Sincroniza otras apariciones del mismo contenido
                    document.querySelectorAll('[data-edit="' + el.dataset.edit + '"]').forEach(function (other) {
                        if (other !== el && !other.hasAttribute('data-modal')) other.innerText = value;
                    });
                })
                .catch(function () { el.innerText = original; })
                .finally(function () { el.classList.remove('ie-saving'); });
        });
    });

    // ---------- Listas / valores especiales (se editan en ventana y recargan) ----------
    document.querySelectorAll('[data-edit][data-modal]').forEach(function (el) {
        el.classList.add('ie-modal-target');
        el.title = 'Clic para editar: ' + el.dataset.label;
        el.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            openModal({
                title: el.dataset.label,
                help: el.dataset.type === 'textarea' ? 'Un elemento por línea.' : '',
                value: el.dataset.value,
                multiline: el.dataset.type === 'textarea',
                onSave: function (value) {
                    save(el.dataset.edit, { value: value }).then(function () { location.reload(); });
                }
            });
        });
    });

    // ---------- Imágenes y videos ----------
    function pickFile(accept, cb) {
        var input = document.createElement('input');
        input.type = 'file';
        input.accept = accept;
        input.addEventListener('change', function () { if (input.files[0]) cb(input.files[0]); });
        input.click();
    }

    var ACCEPT = {
        image: 'image/jpeg,image/png,image/webp,image/gif',
        video: 'video/mp4,video/webm',
        file: 'application/pdf'
    };

    // PDF: actualiza los enlaces que apuntan al archivo
    document.querySelectorAll('[data-edit][data-type="file"]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            e.preventDefault();
            pickFile(ACCEPT.file, function (file) {
                el.classList.add('ie-uploading');
                save(el.dataset.edit, { file: file })
                    .then(function (json) {
                        document.querySelectorAll('[data-file-for="' + el.dataset.edit + '"]').forEach(function (a) { a.href = json.url; });
                        toast('PDF actualizado');
                    })
                    .finally(function () { el.classList.remove('ie-uploading'); });
            });
        });
    });

    // Galerías: agregar y quitar fotos
    document.querySelectorAll('[data-edit][data-type="gallery"]').forEach(function (root) {
        var key = root.dataset.edit;
        var galleryEndpoint = endpoint.replace('__KEY__', encodeURIComponent(key)) + '/galeria';

        function request(url, body) {
            setStatus('Guardando…', 'saving');
            return fetch(url, { method: 'POST', headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' }, body: body, credentials: 'same-origin' })
                .then(function (res) {
                    return res.json().catch(function () { return {}; }).then(function (json) {
                        if (!res.ok) throw new Error((json.errors && Object.values(json.errors)[0][0]) || json.message || 'No se pudo guardar.');
                        setStatus('✓ Guardado', 'ok');
                        return json;
                    });
                })
                .catch(function (err) { setStatus('Error al guardar', 'error'); toast(err.message, 'error'); throw err; });
        }

        var bar = document.createElement('div');
        bar.className = 'ie-gallery-bar';
        bar.innerHTML = '<span>' + root.dataset.label + '</span>';
        var add = document.createElement('button');
        add.type = 'button';
        add.className = 'ie-btn ie-btn-dark';
        add.textContent = '+ Agregar fotos';
        add.addEventListener('click', function () {
            var input = document.createElement('input');
            input.type = 'file';
            input.accept = ACCEPT.image;
            input.multiple = true;
            input.addEventListener('change', function () {
                if (!input.files.length) return;
                var body = new FormData();
                Array.prototype.forEach.call(input.files, function (f) { body.append('files[]', f); });
                root.classList.add('ie-uploading');
                request(galleryEndpoint, body).then(function () { location.reload(); })
                    .finally(function () { root.classList.remove('ie-uploading'); });
            });
            input.click();
        });
        bar.appendChild(add);
        root.insertBefore(bar, root.firstChild);

        root.querySelectorAll('[data-path]').forEach(function (thumb) {
            var x = document.createElement('span');
            x.className = 'ie-gallery-remove';
            x.title = 'Quitar esta foto';
            x.innerHTML = '&#10005;';
            x.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                if (!confirm('¿Quitar esta foto de la galería?')) return;
                var body = new FormData();
                body.append('path', thumb.dataset.path);
                request(galleryEndpoint + '/quitar', body).then(function () { location.reload(); });
            });
            thumb.appendChild(x);
        });
    });

    document.querySelectorAll('[data-edit][data-type="image"], [data-edit][data-type="video"]').forEach(function (el) {
        var isVideo = el.dataset.type === 'video';
        var accept = isVideo ? ACCEPT.video : ACCEPT.image;

        function upload(e) {
            if (e) { e.preventDefault(); e.stopPropagation(); }
            pickFile(accept, function (file) {
                var holder = el.tagName === 'IMG' ? el.parentElement : el;
                holder.classList.add('ie-uploading');
                save(el.dataset.edit, { file: file })
                    .then(function (json) {
                        document.querySelectorAll('[data-edit="' + el.dataset.edit + '"]').forEach(function (target) {
                            if (target.tagName === 'IMG') target.src = json.url;
                        });
                        if (isVideo) {
                            var video = document.querySelector('video[data-video-for="' + el.dataset.edit + '"]');
                            if (video) {
                                video.querySelector('source').src = json.url;
                                video.load();
                                if (video.autoplay) video.play().catch(function () {});
                            } else {
                                location.reload();
                            }
                        }
                        if (el.dataset.edit === 'portada.imagen') {
                            var v = document.querySelector('.hero video');
                            if (v) v.poster = json.url;
                        }
                        toast((isVideo ? 'Video' : 'Imagen') + ' actualizado');
                    })
                    .finally(function () { holder.classList.remove('ie-uploading'); });
            });
        }

        if (el.tagName === 'IMG') {
            // Botón flotante sobre la imagen
            var parent = el.parentElement;
            if (getComputedStyle(parent).position === 'static') parent.style.position = 'relative';
            parent.classList.add('ie-media-holder');
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'ie-media-btn';
            btn.innerHTML = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg> Cambiar imagen';
            btn.addEventListener('click', upload);
            parent.appendChild(btn);
            el.addEventListener('click', upload);
            el.classList.add('ie-media');
        } else {
            el.addEventListener('click', upload);
        }
    });

    // ---------- Enlaces de botones ----------
    document.querySelectorAll('[data-edit-link]').forEach(function (a) {
        if (getComputedStyle(a).position === 'static') a.style.position = 'relative';
        var chip = document.createElement('span');
        chip.className = 'ie-link-chip';
        chip.title = 'Cambiar enlace';
        chip.innerHTML = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>';
        chip.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            openModal({
                title: a.dataset.label,
                help: 'Puede ser una dirección web (https://…) o una sección de esta página (#contacto).',
                value: a.dataset.linkValue,
                onSave: function (value) {
                    save(a.dataset.editLink, { value: value }).then(function () {
                        a.dataset.linkValue = value;
                        a.setAttribute('href', value);
                        toast('Enlace actualizado');
                    });
                }
            });
        });
        a.appendChild(chip);
    });

    // ---------- En modo edición los enlaces no navegan (salvo anclas y la barra) ----------
    document.addEventListener('click', function (e) {
        var a = e.target.closest('a');
        if (!a || a.classList.contains('ie-exit')) return;
        var href = a.getAttribute('href') || '';
        var isAnchor = href.charAt(0) === '#' || (href.indexOf('#') !== -1 && href.split('#')[0].replace(location.origin, '') === location.pathname);
        if (a.querySelector('[data-edit]') || a.hasAttribute('data-edit-link') || !isAnchor) {
            e.preventDefault();
        }
    }, true);

    // Evita que los formularios se envíen mientras se edita
    document.querySelectorAll('form').forEach(function (f) {
        f.addEventListener('submit', function (e) { e.preventDefault(); toast('Los formularios están desactivados en modo edición'); });
    });

    // Avisar si se intenta salir con un texto enfocado sin guardar
    window.addEventListener('beforeunload', function (e) {
        var active = document.activeElement;
        if (active && active.isContentEditable && active.innerText.trim() !== '') {
            active.blur();
        }
    });
})();

// Panel de administración — interacciones (sin dependencias)
(function () {
    // Menú lateral en móvil
    var sidebar = document.getElementById('sidebar');
    var backdrop = document.getElementById('backdrop');
    var toggle = document.getElementById('menu-toggle');
    function setMenu(open) {
        if (!sidebar) return;
        sidebar.classList.toggle('open', open);
        backdrop && backdrop.classList.toggle('open', open);
    }
    toggle && toggle.addEventListener('click', function () { setMenu(!sidebar.classList.contains('open')); });
    backdrop && backdrop.addEventListener('click', function () { setMenu(false); });

    // Alertas: cerrar manualmente y auto-ocultar las de éxito
    document.querySelectorAll('.alert').forEach(function (alert) {
        var close = alert.querySelector('.close');
        close && close.addEventListener('click', function () { alert.remove(); });
        if (alert.hasAttribute('data-dismissible')) {
            setTimeout(function () {
                alert.style.transition = 'opacity .4s';
                alert.style.opacity = '0';
                setTimeout(function () { alert.remove(); }, 400);
            }, 4500);
        }
    });

    // Subida de imágenes: vista previa y arrastrar/soltar
    document.querySelectorAll('.dropzone').forEach(function (zone) {
        var input = zone.querySelector('input[type=file]');
        var thumb = zone.querySelector('.thumb');
        var name = zone.querySelector('.filename');
        if (!input) return;

        ['dragenter', 'dragover'].forEach(function (ev) {
            zone.addEventListener(ev, function () { zone.classList.add('dragover'); });
        });
        ['dragleave', 'drop'].forEach(function (ev) {
            zone.addEventListener(ev, function () { zone.classList.remove('dragover'); });
        });

        input.addEventListener('change', function () {
            var file = input.files && input.files[0];
            if (!file) return;
            if (name) name.textContent = input.files.length > 1 ? input.files.length + ' archivos seleccionados' : file.name;
            if (thumb && file.type.indexOf('image/') === 0) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    thumb.innerHTML = '';
                    var img = document.createElement('img');
                    img.src = e.target.result;
                    img.alt = '';
                    thumb.appendChild(img);
                };
                reader.readAsDataURL(file);
            }
            var remove = zone.parentElement.querySelector('input[name^="remove"]');
            if (remove) remove.checked = false;
        });
    });

    // Sincroniza selector de color con su campo de texto
    document.querySelectorAll('.color-field').forEach(function (wrap) {
        var picker = wrap.querySelector('input[type=color]');
        var text = wrap.querySelector('input[type=text]');
        if (!picker || !text) return;
        picker.addEventListener('input', function () { text.value = picker.value; });
        text.addEventListener('input', function () {
            if (/^#[0-9a-fA-F]{6}$/.test(text.value)) picker.value = text.value;
        });
    });

    // Aviso de cambios sin guardar
    document.querySelectorAll('form[data-track-changes]').forEach(function (form) {
        var hint = form.querySelector('.sticky-save .hint');
        var dirty = false;
        function markDirty() {
            if (dirty) return;
            dirty = true;
            if (hint) {
                hint.classList.add('dirty');
                hint.lastChild.textContent = ' Tienes cambios sin guardar';
            }
        }
        form.addEventListener('input', markDirty);
        form.addEventListener('change', markDirty);
        form.addEventListener('submit', function () { dirty = false; });
        window.addEventListener('beforeunload', function (e) {
            if (dirty) { e.preventDefault(); e.returnValue = ''; }
        });
    });

    // Confirmaciones de borrado
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!window.confirm(form.getAttribute('data-confirm'))) e.preventDefault();
        });
    });

    // Barra de formato del editor de entradas (inserta Markdown simple)
    document.querySelectorAll('.md-toolbar').forEach(function (bar) {
        var area = document.getElementById(bar.dataset.target);
        if (!area) return;

        function wrap(before, after, placeholder) {
            var start = area.selectionStart, end = area.selectionEnd;
            var selected = area.value.slice(start, end) || placeholder;
            area.setRangeText(before + selected + after, start, end, 'end');
            area.focus();
            area.setSelectionRange(start + before.length, start + before.length + selected.length);
            area.dispatchEvent(new Event('input', { bubbles: true }));
        }
        function prefixLines(prefix, placeholder) {
            var start = area.value.lastIndexOf('\n', area.selectionStart - 1) + 1;
            var end = area.selectionEnd;
            var text = area.value.slice(start, end) || placeholder;
            var result = text.split('\n').map(function (l) { return prefix + l; }).join('\n');
            area.setRangeText(result, start, end, 'end');
            area.focus();
            area.dispatchEvent(new Event('input', { bubbles: true }));
        }

        bar.addEventListener('click', function (e) {
            var btn = e.target.closest('button[data-md]');
            if (!btn) return;
            switch (btn.dataset.md) {
                case 'bold': wrap('**', '**', 'texto en negrita'); break;
                case 'italic': wrap('*', '*', 'texto en cursiva'); break;
                case 'heading': prefixLines('## ', 'Subtítulo'); break;
                case 'list': prefixLines('- ', 'Elemento de la lista'); break;
                case 'quote': prefixLines('> ', 'Cita'); break;
                case 'link':
                    var url = window.prompt('Dirección del enlace (https://…)', 'https://');
                    if (url) wrap('[', '](' + url + ')', 'texto del enlace');
                    break;
            }
        });
    });
})();

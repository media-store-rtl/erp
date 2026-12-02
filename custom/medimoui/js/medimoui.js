/* MedimoUI workspace enhancements. No business data or workflow changes. */
(function () {
    'use strict';

    function ready(fn) {
        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', fn);
        else fn();
    }

    ready(function () {
        if (document.body.classList.contains('bodylogin')) return;

        var menuRoot = document.querySelector('#id-left') || document.querySelector('#id-right');
        var menuTitles = Array.prototype.slice.call(document.querySelectorAll('.menu_titre'));

        // Accessible, reversible accordion groups for Dolibarr's native left menu.
        menuTitles.forEach(function (title, index) {
            if (title.querySelector('.mm-menu-toggle')) return;
            var content = [];
            var node = title.nextElementSibling;
            while (node && !node.classList.contains('menu_titre')) {
                if (!node.classList.contains('menu_top') && !node.classList.contains('menu_end')) content.push(node);
                node = node.nextElementSibling;
            }
            if (!content.length) return;

            var toggle = document.createElement('button');
            toggle.type = 'button';
            toggle.className = 'mm-menu-toggle';
            toggle.setAttribute('aria-label', 'باز و بسته کردن گروه منو');
            toggle.setAttribute('aria-expanded', 'true');
            toggle.innerHTML = '<span aria-hidden="true">⌄</span>';
            title.appendChild(toggle);
            title.classList.add('mm-menu-group');
            content.forEach(function (item) { item.classList.add('mm-menu-child'); });

            toggle.addEventListener('click', function () {
                var expanded = toggle.getAttribute('aria-expanded') === 'true';
                toggle.setAttribute('aria-expanded', expanded ? 'false' : 'true');
                title.classList.toggle('mm-menu-collapsed', expanded);
                content.forEach(function (item) { item.hidden = expanded; });
            });

            // Keep the currently active group open.
            if (title.parentNode && (title.parentNode.querySelector('.vsmenu[class*="here"], .vsmenu.selected') ||
                content.some(function (item) { return item.querySelector('.vsmenu.here, .vsmenu.selected, a[class*="here"]'); }))) {
                title.classList.remove('mm-menu-collapsed');
            }
        });

        // Build a searchable command palette from links the current user can already access.
        var links = Array.prototype.slice.call(document.querySelectorAll(
            '#id-top a, #id-left a, #id-right a, .menu_titre a, .menu_contenu a'
        )).filter(function (a) {
            var label = (a.innerText || a.textContent || '').replace(/\s+/g, ' ').trim();
            return label && a.getAttribute('href') && a.getAttribute('href') !== '#';
        });

        var seen = Object.create(null);
        links = links.filter(function (a) {
            var href = a.href;
            if (seen[href]) return false;
            seen[href] = true;
            return true;
        });

        var launcher = document.createElement('button');
        launcher.type = 'button';
        launcher.className = 'mm-command-trigger';
        launcher.innerHTML = '<span class="mm-command-icon" aria-hidden="true">⌕</span><span>جست‌وجوی سریع</span><kbd>Ctrl K</kbd>';
        launcher.setAttribute('aria-label', 'جست‌وجوی سریع در منوها و صفحات');
        (document.querySelector('#id-top') || document.body).appendChild(launcher);

        var overlay = document.createElement('div');
        overlay.className = 'mm-command-overlay';
        overlay.hidden = true;
        overlay.innerHTML =
            '<div class="mm-command-dialog" role="dialog" aria-modal="true" aria-label="جست‌وجوی سریع">' +
              '<div class="mm-command-head"><span>دسترسی سریع</span><button type="button" class="mm-command-close" aria-label="بستن">×</button></div>' +
              '<input class="mm-command-input" type="search" autocomplete="off" placeholder="نام بخش یا عملیات را جست‌وجو کنید…" />' +
              '<div class="mm-command-hint">برای باز کردن نتیجه Enter بزنید · برای بستن Esc</div>' +
              '<div class="mm-command-results" role="listbox"></div>' +
            '</div>';
        document.body.appendChild(overlay);

        var search = overlay.querySelector('.mm-command-input');
        var results = overlay.querySelector('.mm-command-results');
        var close = overlay.querySelector('.mm-command-close');
        var activeIndex = 0;
        var current = [];

        function renderResults(query) {
            var q = (query || '').toLocaleLowerCase('fa').trim();
            current = links.filter(function (a) {
                var label = (a.innerText || a.textContent || '').replace(/\s+/g, ' ').trim();
                return !q || label.toLocaleLowerCase('fa').indexOf(q) !== -1;
            }).slice(0, 30);
            activeIndex = 0;
            results.innerHTML = '';
            if (!current.length) {
                var empty = document.createElement('div');
                empty.className = 'mm-command-empty';
                empty.textContent = 'نتیجه‌ای پیدا نشد';
                results.appendChild(empty);
                return;
            }
            current.forEach(function (a, i) {
                var item = document.createElement('a');
                item.className = 'mm-command-result' + (i === 0 ? ' is-active' : '');
                item.href = a.href;
                item.setAttribute('role', 'option');
                var icon = document.createElement('span');
                icon.className = 'mm-command-result-icon';
                icon.textContent = '↗';
                var label = document.createElement('span');
                label.textContent = (a.innerText || a.textContent || '').replace(/\s+/g, ' ').trim();
                item.appendChild(label);
                item.appendChild(icon);
                item.addEventListener('mouseenter', function () { setActive(i); });
                results.appendChild(item);
            });
        }

        function setActive(index) {
            var items = results.querySelectorAll('.mm-command-result');
            if (!items.length) return;
            activeIndex = (index + items.length) % items.length;
            Array.prototype.forEach.call(items, function (item, i) {
                item.classList.toggle('is-active', i === activeIndex);
            });
            items[activeIndex].scrollIntoView({ block: 'nearest' });
        }

        function openPalette() {
            overlay.hidden = false;
            document.body.classList.add('mm-command-open');
            search.value = '';
            renderResults('');
            window.setTimeout(function () { search.focus(); }, 20);
        }
        function closePalette() {
            overlay.hidden = true;
            document.body.classList.remove('mm-command-open');
            launcher.focus();
        }

        launcher.addEventListener('click', openPalette);
        close.addEventListener('click', closePalette);
        overlay.addEventListener('mousedown', function (event) {
            if (event.target === overlay) closePalette();
        });
        search.addEventListener('input', function () { renderResults(search.value); });
        search.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowDown') { event.preventDefault(); setActive(activeIndex + 1); }
            if (event.key === 'ArrowUp') { event.preventDefault(); setActive(activeIndex - 1); }
            if (event.key === 'Enter' && current[activeIndex]) window.location.href = current[activeIndex].href;
            if (event.key === 'Escape') closePalette();
        });
        document.addEventListener('keydown', function (event) {
            if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
                event.preventDefault();
                if (overlay.hidden) openPalette(); else closePalette();
            }
            if (event.key === 'Escape' && !overlay.hidden) closePalette();
        });

        // A compact filter directly above the native left navigation.
        if (menuRoot && menuTitles.length) {
            var filterWrap = document.createElement('div');
            filterWrap.className = 'mm-menu-filter-wrap';
            filterWrap.innerHTML = '<span aria-hidden="true">⌕</span><input type="search" placeholder="فیلتر منو…" aria-label="فیلتر منو" />';
            menuRoot.insertBefore(filterWrap, menuRoot.firstChild);
            var filter = filterWrap.querySelector('input');
            filter.addEventListener('input', function () {
                var q = filter.value.toLocaleLowerCase('fa').trim();
                menuTitles.forEach(function (title) {
                    var node = title.nextElementSibling;
                    var group = [];
                    while (node && !node.classList.contains('menu_titre')) {
                        if (node.classList.contains('menu_contenu')) group.push(node);
                        node = node.nextElementSibling;
                    }
                    var match = !q || title.textContent.toLocaleLowerCase('fa').indexOf(q) !== -1 ||
                        group.some(function (item) { return item.textContent.toLocaleLowerCase('fa').indexOf(q) !== -1; });
                    title.hidden = !match;
                    node = title.nextElementSibling;
                    while (node && !node.classList.contains('menu_titre')) {
                        if (node.classList.contains('menu_contenu') || node.classList.contains('menu_top') || node.classList.contains('menu_end')) {
                            node.hidden = !match || (!!q && !node.classList.contains('menu_top') && !node.classList.contains('menu_end') &&
                                node.textContent.toLocaleLowerCase('fa').indexOf(q) === -1);
                            if (q && match && node.classList.contains('menu_contenu')) node.hidden = false;
                        }
                        node = node.nextElementSibling;
                    }
                });
            });
        }

        // Add an unobtrusive helper label to the home dashboard without replacing native widgets.
        var homeTitle = document.querySelector('.titleforhome, .titre.titleforhome');
        if (homeTitle && !homeTitle.querySelector('.mm-home-caption')) {
            var caption = document.createElement('div');
            caption.className = 'mm-home-caption';
            caption.textContent = 'نمای کلی فعالیت‌ها و دسترسی سریع به بخش‌های پرکاربرد';
            homeTitle.appendChild(caption);
        }
    });
})();
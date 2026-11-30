(function () {
    var main = document.getElementById('content');
    var nav = document.getElementById('site-nav');
    var toggle = document.querySelector('.nav-toggle');
    var cache = new Map();
    var transitionTimer = null;
    var navigating = false;
    var backToTop = document.querySelector('.back-to-top');

    if (!main) return;

    cache.set(location.pathname.replace(/^.*\//, '') || 'index.php', {
        html: main.innerHTML,
        title: document.title,
        bodyClass: document.body.className,
        description: document.querySelector('meta[name="description"]')?.content || ''
    });

    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            var open = nav.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    function pageName(url) {
        var name = new URL(url, location.href).pathname.split('/').pop();
        return name || 'index.php';
    }

    function updateActiveLink(name) {
        if (!nav) return;
        nav.querySelectorAll('a').forEach(function (link) {
            if (pageName(link.getAttribute('href')) === name) {
                link.setAttribute('aria-current', 'page');
            } else {
                link.removeAttribute('aria-current');
            }
        });
        nav.classList.remove('is-open');
        if (toggle) toggle.setAttribute('aria-expanded', 'false');
    }

    function updateMeta(doc, name) {
        var title = doc.querySelector('title')?.textContent || 'Nearfield';
        var description = doc.querySelector('meta[name="description"]')?.getAttribute('content') || '';
        var bodyClass = doc.body.className || '';

        document.title = title;
        document.body.className = bodyClass;
        var meta = document.querySelector('meta[name="description"]');
        if (meta) meta.setAttribute('content', description);

        try {
            cache.set(name, { html: doc.querySelector('main')?.innerHTML || '', title: title, bodyClass: bodyClass, description: description });
        } catch (_) {}
    }

    function fetchPage(url) {
        var name = pageName(url);
        if (cache.has(name)) return Promise.resolve(cache.get(name));

        return fetch(url, { headers: { 'X-Requested-With': 'Nearfield-Navigation' }, credentials: 'same-origin' })
            .then(function (response) {
                if (!response.ok) throw new Error('Page unavailable');
                return response.text();
            })
            .then(function (text) {
                var doc = new DOMParser().parseFromString(text, 'text/html');
                var pageMain = doc.querySelector('main');
                if (!pageMain) throw new Error('Page content unavailable');

                var page = {
                    html: pageMain.innerHTML,
                    title: doc.querySelector('title')?.textContent || 'Nearfield',
                    bodyClass: doc.body.className || '',
                    description: doc.querySelector('meta[name="description"]')?.getAttribute('content') || ''
                };
                cache.set(name, page);
                return page;
            });
    }

    function beginTransition() {
        document.body.classList.add('page-changing');
        clearTimeout(transitionTimer);
    }

    function finishTransition() {
        transitionTimer = setTimeout(function () {
            document.body.classList.remove('page-changing');
            document.body.classList.remove('page-entering');
        }, 420);
    }

    function navigate(url, pushHistory) {
        if (navigating) return;
        var target = new URL(url, location.href);
        if (target.origin !== location.origin) return;
        var name = pageName(target);

        navigating = true;
        beginTransition();

        fetchPage(target.pathname + target.search + target.hash)
            .then(function (page) {
                setTimeout(function () {
                    main.innerHTML = page.html;
                    document.title = page.title;
                    document.body.className = page.bodyClass;
                    var meta = document.querySelector('meta[name="description"]');
                    if (meta) meta.setAttribute('content', page.description);

                    if (pushHistory !== false) history.pushState({ page: name }, '', target.pathname + target.search + target.hash);
                    updateActiveLink(name);
                    window.scrollTo({ top: 0, behavior: 'auto' });

                    document.body.classList.remove('page-changing');
                    document.body.classList.add('page-entering');
                    finishTransition();
                    navigating = false;
                }, 210);
            })
            .catch(function () {
                navigating = false;
                document.body.classList.remove('page-changing', 'page-entering');
                location.href = target.href;
            });
    }

    document.addEventListener('click', function (event) {
        var link = event.target.closest('a');
        if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

        var target = new URL(link.href, location.href);
        if (target.origin !== location.origin) return;
        if (!/\.php(?:$|[?#])/.test(target.pathname)) return;
        if (link.hasAttribute('download') || link.target === '_blank') return;

        event.preventDefault();
        navigate(target.href, true);
    });

    window.addEventListener('popstate', function () {
        navigate(location.href, false);
    });

    // Warm the cache when a pointer approaches a navigation link.
    if (nav) {
        nav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('pointerenter', function () {
                fetchPage(link.href).catch(function () {});
            });
        });

        window.addEventListener('load', function () {
            window.setTimeout(function () {
                nav.querySelectorAll('a').forEach(function (link) {
                    fetchPage(link.href).catch(function () {});
                });
            }, 900);
        });
    }

    // Mobile menu only.
    nav?.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            nav.classList.remove('is-open');
            if (toggle) toggle.setAttribute('aria-expanded', 'false');
        });
    });

    function updateBackToTop() {
        if (!backToTop) return;
        backToTop.classList.toggle('is-visible', window.scrollY > 420);
    }

    if (backToTop) {
        backToTop.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
        window.addEventListener('scroll', updateBackToTop, { passive: true });
        updateBackToTop();
    }
})();

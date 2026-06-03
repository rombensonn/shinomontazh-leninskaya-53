(function () {
    var desktopMotion = window.matchMedia('(hover: hover) and (pointer: fine) and (min-width: 769px) and (prefers-reduced-motion: no-preference)');
    var isDesktopMotion = desktopMotion.matches;

    var statusNode = document.querySelector('[data-open-status]');
    if (statusNode && window.Intl) {
        var parts = new Intl.DateTimeFormat('ru-RU', {
            timeZone: 'Europe/Moscow',
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        }).formatToParts(new Date());

        var hour = Number((parts.find(function (part) { return part.type === 'hour'; }) || {}).value || 0);
        var minute = Number((parts.find(function (part) { return part.type === 'minute'; }) || {}).value || 0);
        var total = hour * 60 + minute;
        var isOpen = total >= 600 && total < 1200;

        statusNode.textContent = isOpen
            ? '\u0421\u0435\u0439\u0447\u0430\u0441 \u043e\u0442\u043a\u0440\u044b\u0442\u043e - \u0434\u043e 20:00'
            : '\u0421\u0435\u0439\u0447\u0430\u0441 \u0437\u0430\u043a\u0440\u044b\u0442\u043e - \u043e\u0442\u043a\u0440\u043e\u0435\u0442\u0441\u044f \u0432 10:00';
    }

    var serviceSelect = document.querySelector('select[name="service"]');
    var leadForm = document.querySelector('.lead-form');
    var serviceButtons = document.querySelectorAll('[data-service]');

    if (leadForm && window.location.hostname.indexOf('github.io') !== -1) {
        leadForm.addEventListener('submit', function (event) {
            event.preventDefault();

            var existingNotice = leadForm.querySelector('[data-static-notice]');
            if (!existingNotice) {
                existingNotice = document.createElement('div');
                existingNotice.className = 'notice notice-success';
                existingNotice.setAttribute('role', 'status');
                existingNotice.setAttribute('data-static-notice', 'true');
                existingNotice.textContent = 'На GitHub Pages форма открыта как preview без PHP. Для записи позвоните по номеру на сайте.';
                leadForm.insertBefore(existingNotice, leadForm.firstElementChild);
            }

            existingNotice.scrollIntoView({
                behavior: isDesktopMotion ? 'smooth' : 'auto',
                block: 'center'
            });
        });
    }

    serviceButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            if (serviceSelect) {
                serviceSelect.value = button.getAttribute('data-service') || '';
            }
            if (leadForm) {
                leadForm.scrollIntoView({
                    behavior: isDesktopMotion ? 'smooth' : 'auto',
                    block: 'start'
                });
                var phoneInput = leadForm.querySelector('input[name="phone"]');
                if (phoneInput) {
                    window.setTimeout(function () {
                        phoneInput.focus();
                    }, isDesktopMotion ? 320 : 0);
                }
            }
        });
    });

    var phoneInput = document.querySelector('input[name="phone"]');
    if (phoneInput) {
        phoneInput.addEventListener('input', function () {
            phoneInput.value = phoneInput.value
                .replace(/[^\d+\s().-]/g, '')
                .slice(0, 24);
        });
    }

    if (isDesktopMotion && 'IntersectionObserver' in window) {
        document.documentElement.classList.add('motion-ready');
        var revealItems = document.querySelectorAll('.reveal-item');
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

        revealItems.forEach(function (item, index) {
            item.style.transitionDelay = Math.min(index * 32, 180) + 'ms';
            observer.observe(item);
        });
    } else {
        document.querySelectorAll('.reveal-item').forEach(function (item) {
            item.classList.add('is-visible');
        });
    }
})();

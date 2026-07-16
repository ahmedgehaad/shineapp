document.addEventListener('DOMContentLoaded', function () {
    if (typeof lucide !== 'undefined') lucide.createIcons();

    // Sticky header
    const header = document.getElementById('site-header');
    if (header) {
        window.addEventListener('scroll', function () {
            header.classList.toggle('scrolled', window.scrollY > 30);
        });
    }

    // Mobile menu
    const burger = document.getElementById('burger');
    const mobileMenu = document.getElementById('mobileMenu');
    const mclose = document.getElementById('mclose');
    if (burger && mobileMenu) {
        burger.addEventListener('click', function () { mobileMenu.classList.add('open'); });
        if (mclose) mclose.addEventListener('click', function () { mobileMenu.classList.remove('open'); });
    }

    // Active nav link
    const currentPage = location.pathname.split('/').filter(Boolean).pop() || '/';
    document.querySelectorAll('.nav-menu a, .mobile-menu a').forEach(function (a) {
        const href = a.getAttribute('href');
        if (href === currentPage || (currentPage === '/' && href === '/')) {
            a.classList.add('active');
        }
    });

    // FAQ accordion
    document.querySelectorAll('.faq-q').forEach(function (q) {
        if (q.dataset.bound === '1') return;
        q.dataset.bound = '1';
        q.addEventListener('click', function () {
            const item = this.closest('.faq-item');
            const wasOpen = item.classList.contains('open');
            item.closest('.faq').querySelectorAll('.faq-item').forEach(function (i) { i.classList.remove('open'); });
            if (!wasOpen) item.classList.add('open');
        });
    });

    // Generic tabs (data-tabs container)
    document.querySelectorAll('[data-tabs]').forEach(function (tabsContainer) {
        if (tabsContainer.dataset.bound === '1') return;
        tabsContainer.dataset.bound = '1';
        const buttons = tabsContainer.querySelectorAll('[data-tab]');
        let scope = tabsContainer.parentElement;
        while (scope && !scope.querySelector('[data-panel]')) {
            scope = scope.parentElement;
        }
        const panels = scope ? scope.querySelectorAll('[data-panel]') : document.querySelectorAll('[data-panel]');
        const activateTab = function (button) {
            const target = button.getAttribute('data-tab');
            buttons.forEach(function (b) { b.classList.remove('active'); });
            button.classList.add('active');
            panels.forEach(function (p) {
                p.classList.toggle('active', p.getAttribute('data-panel') === target);
            });
        };
        buttons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                activateTab(this);
            }.bind(btn));
        });
        const activeButton = Array.from(buttons).find(function (button) { return button.classList.contains('active'); }) || buttons[0];
        if (activeButton) activateTab(activeButton);
    });

    // Filter sidebar mobile toggle
    const filterToggle = document.getElementById('filterToggle');
    const filterSidebar = document.querySelector('.filter-sidebar');
    if (filterToggle && filterSidebar) {
        filterToggle.addEventListener('click', function () {
            filterSidebar.classList.toggle('open');
            filterSidebar.classList.toggle('mobile-open');
        });
    }

    // Date inputs min=today
    document.querySelectorAll('input[type="date"]').forEach(function (d) {
        d.setAttribute('min', new Date().toISOString().split('T')[0]);
    });

    // Filter tags toggle
    document.querySelectorAll('.filter-tags .tag').forEach(function (tag) {
        tag.addEventListener('click', function () { this.classList.toggle('active'); });
    });

    // Booking option cards (data-option-group)
    document.querySelectorAll('[data-option-group]').forEach(function (group) {
        group.querySelectorAll('.option-card').forEach(function (card) {
            card.addEventListener('click', function () {
                group.querySelectorAll('.option-card').forEach(function (c) { c.classList.remove('selected'); });
                this.classList.add('selected');
            });
        });
    });

    // Static form submit handler
    document.querySelectorAll('form[data-static]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const btn = form.querySelector('[type="submit"]');
            if (btn) {
                const original = btn.textContent;
                btn.textContent = 'تم بنجاح ✓';
                btn.disabled = true;
                setTimeout(function () { btn.textContent = original; btn.disabled = false; }, 2500);
            }
        });
    });

    // Smooth scroll for anchors
    document.querySelectorAll('a[href^="#"]').forEach(function (a) {
        if (a.dataset.bound === '1') return;
        a.dataset.bound = '1';
        a.addEventListener('click', function (e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
        });
    });

    // Photo gallery lightbox
    document.querySelectorAll('.portfolio-grid img, .gallery-img').forEach(function (img) {
        if (img.dataset.bound === '1') return;
        img.dataset.bound = '1';
        img.style.cursor = 'pointer';
        img.addEventListener('click', function () {
            const overlay = document.createElement('div');
            overlay.style.cssText = 'position:fixed;inset:0;background:rgba(0,0,0,.85);z-index:9999;display:flex;align-items:center;justify-content:center;cursor:pointer;animation:fadeIn .25s';
            const big = document.createElement('img');
            big.src = this.src.replace(/w=\d+/, 'w=1200').replace(/h=\d+/, 'h=800');
            big.style.cssText = 'max-width:90%;max-height:90%;border-radius:14px;object-fit:contain';
            overlay.appendChild(big);
            overlay.addEventListener('click', function () { overlay.remove(); });
            document.body.appendChild(overlay);
        });
    });

    initBookingFlow(document);
    initDynamicPage(document);
});

function initDynamicPage(root) {
    if (typeof lucide !== 'undefined') lucide.createIcons();

    root.querySelectorAll('.faq-q').forEach(function (q) {
        if (q.dataset.bound === '1') return;
        q.dataset.bound = '1';
        q.addEventListener('click', function () {
            const item = this.closest('.faq-item');
            if (!item) return;
            const wasOpen = item.classList.contains('open');
            const faq = item.closest('.faq');
            if (faq) faq.querySelectorAll('.faq-item').forEach(function (i) { i.classList.remove('open'); });
            if (!wasOpen) item.classList.add('open');
        });
    });

    root.querySelectorAll('[data-tabs]').forEach(function (tabsContainer) {
        if (tabsContainer.dataset.bound === '1') return;
        tabsContainer.dataset.bound = '1';
        const buttons = tabsContainer.querySelectorAll('[data-tab]');
        let scope = tabsContainer.parentElement;
        while (scope && !scope.querySelector('[data-panel]')) {
            scope = scope.parentElement;
        }
        const panels = scope ? scope.querySelectorAll('[data-panel]') : document.querySelectorAll('[data-panel]');
        const activateTab = function (button) {
            const target = button.getAttribute('data-tab');
            buttons.forEach(function (b) { b.classList.remove('active'); });
            button.classList.add('active');
            panels.forEach(function (p) {
                p.classList.toggle('active', p.getAttribute('data-panel') === target);
            });
        };
        buttons.forEach(function (btn) {
            btn.addEventListener('click', function () { activateTab(btn); });
        });
        const activeButton = Array.from(buttons).find(function (button) { return button.classList.contains('active'); }) || buttons[0];
        if (activeButton) activateTab(activeButton);
    });

    root.querySelectorAll('[data-review-filter]').forEach(function (button) {
        if (button.dataset.bound === '1') return;
        button.dataset.bound = '1';
        button.addEventListener('click', function () {
            var filter = button.dataset.reviewFilter;
            document.querySelectorAll('[data-review-filter]').forEach(function (btn) { btn.classList.remove('active'); });
            button.classList.add('active');
            document.querySelectorAll('[data-review-service]').forEach(function (card) {
                card.style.display = filter === 'all' || card.dataset.reviewService === filter ? '' : 'none';
            });
        });
    });

    root.querySelectorAll('input[type="date"]').forEach(function (d) {
        if (!d.getAttribute('min')) d.setAttribute('min', new Date().toISOString().split('T')[0]);
    });

    root.querySelectorAll('a[href^="#"]').forEach(function (a) {
        if (a.dataset.bound === '1') return;
        a.dataset.bound = '1';
        a.addEventListener('click', function (e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
        });
    });

    root.querySelectorAll('.portfolio-grid img, .gallery-img').forEach(function (img) {
        if (img.dataset.bound === '1') return;
        img.dataset.bound = '1';
        img.style.cursor = 'pointer';
        img.addEventListener('click', function () {
            const overlay = document.createElement('div');
            overlay.style.cssText = 'position:fixed;inset:0;background:rgba(0,0,0,.85);z-index:9999;display:flex;align-items:center;justify-content:center;cursor:pointer;animation:fadeIn .25s';
            const big = document.createElement('img');
            big.src = this.src.replace(/w=\d+/, 'w=1200').replace(/h=\d+/, 'h=800');
            big.style.cssText = 'max-width:90%;max-height:90%;border-radius:14px;object-fit:contain';
            overlay.appendChild(big);
            overlay.addEventListener('click', function () { overlay.remove(); });
            document.body.appendChild(overlay);
        });
    });
}

function isPublicPjaxLink(link) {
    return false;
    if (!link || !link.href) return false;
    if (link.target && link.target !== '_self') return false;
    if (link.hasAttribute('download')) return false;
    if (link.dataset.noPjax === 'true') return false;
    if (link.closest('[data-no-pjax]')) return false;
    var url = new URL(link.href, window.location.href);
    if (url.origin !== window.location.origin) return false;
    if (url.hash && url.pathname === window.location.pathname && url.search === window.location.search) return false;
    var blockedPrefixes = ['/admin', '/dashboard', '/vendor'];
    if (blockedPrefixes.some(function (prefix) { return url.pathname.startsWith(prefix); })) return false;
    return ['GET', ''].includes((link.dataset.method || '').toUpperCase());
}

async function navigateMain(url, push) {
    document.documentElement.classList.add('is-page-loading');
    var response = await fetch(url, {
        credentials: 'same-origin',
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' }
    });
    if (!response.ok) throw new Error('Navigation failed');

    var text = await response.text();
    var doc = new DOMParser().parseFromString(text, 'text/html');
    var nextMain = doc.querySelector('main');
    var currentMain = document.querySelector('main');
    if (!nextMain || !currentMain) {
        window.location.href = url;
        return;
    }

    currentMain.replaceWith(nextMain);
    document.title = doc.title || document.title;
    document.querySelectorAll('.mobile-menu.open').forEach(function (menu) { menu.classList.remove('open'); });
    document.querySelectorAll('.nav-menu a, .mobile-menu a').forEach(function (a) {
        var href = new URL(a.href, window.location.origin);
        a.classList.toggle('active', href.pathname === new URL(url, window.location.origin).pathname);
    });
    if (push) window.history.pushState({ pjax: true }, '', url);
    initBookingFlow(nextMain);
    initDynamicPage(nextMain);
    window.scrollTo({ top: 0, behavior: 'smooth' });
    document.documentElement.classList.remove('is-page-loading');
}

function initBookingFlow(root) {
    root.querySelectorAll('[data-svc-label]').forEach(function (card) {
        if (card.dataset.bookingBound === '1') return;
        card.dataset.bookingBound = '1';
        card.addEventListener('click', function () {
            syncServiceCard(card);
        });
        var input = card.querySelector('input');
        if (input && input.checked) syncServiceCard(card);
    });

    root.querySelectorAll('[data-time-slot]').forEach(function (slot) {
        if (slot.dataset.bookingBound === '1') return;
        slot.dataset.bookingBound = '1';
        slot.addEventListener('click', function () {
            syncTimeSlot(slot);
        });
        var input = slot.querySelector('input');
        if (input && input.checked) syncTimeSlot(slot);
    });

    root.querySelectorAll('[data-loc-label]').forEach(function (label) {
        if (label.dataset.bookingBound === '1') return;
        label.dataset.bookingBound = '1';
        label.addEventListener('click', function () {
            syncLocationOption(label);
        });
        var input = label.querySelector('input');
        if (input && input.checked) syncLocationOption(label);
    });
}

function syncServiceCard(card) {
    var shell = card.closest('[data-booking-shell]') || document;
    shell.querySelectorAll('[data-svc-label]').forEach(function (item) { item.classList.remove('selected'); });
    card.classList.add('selected');
    var input = card.querySelector('input');
    if (input) input.checked = true;
    var fields = {
        name: shell.querySelector('#selectedServiceName'),
        duration: shell.querySelector('#selectedServiceDuration'),
        buffer: shell.querySelector('#selectedServiceBuffer'),
        price: shell.querySelector('#selectedServicePrice'),
        homePrice: shell.querySelector('#selectedServiceHomePrice'),
        deposit: shell.querySelector('#selectedServiceDeposit'),
        note: shell.querySelector('#selectedServiceNote')
    };
    if (!fields.name) return;
    fields.name.textContent = card.dataset.serviceName || '-';
    fields.duration.textContent = (card.dataset.serviceDuration || '-') + ' دقيقة';
    fields.buffer.textContent = 'تجهيز ' + (card.dataset.servicePrep || 0) + 'د / تنظيف ' + (card.dataset.serviceCleanup || 0) + 'د';
    fields.price.textContent = (card.dataset.servicePrice || '-') + ' جنيه';
    fields.homePrice.textContent = card.dataset.serviceHomePrice ? card.dataset.serviceHomePrice + ' جنيه' : 'غير متاح';
    if (fields.deposit) fields.deposit.textContent = (card.dataset.serviceDeposit || 0) + '%';
    if (fields.note) {
        if (card.dataset.serviceNote) {
            fields.note.textContent = card.dataset.serviceNote;
            fields.note.style.display = '';
        } else {
            fields.note.style.display = 'none';
        }
    }
}

function syncTimeSlot(slot) {
    var shell = slot.closest('[data-booking-shell]') || document;
    var summary = shell.querySelector('#selectedSlotSummary');
    var method = shell.querySelector('#selectedSlotMethod');
    var input = slot.querySelector('input');
    if (input) input.checked = true;
    if (summary) summary.textContent = (slot.dataset.slotDate || '') + ' · ' + (slot.dataset.slotTime || '');
    if (method) method.textContent = slot.dataset.slotMethod || '-';
}

function syncLocationOption(label) {
    var shell = label.closest('[data-booking-shell]') || document;
    var input = label.querySelector('input');
    if (!input || input.disabled) return;
    shell.querySelectorAll('[data-loc-label]').forEach(function (item) {
        item.classList.remove('is-selected');
        item.style.borderColor = '';
    });
    label.classList.add('is-selected');
    input.checked = true;
    var nameField = shell.querySelector('#selectedLocationName');
    var priceField = shell.querySelector('#selectedLocationPrice');
    var addressInput = shell.querySelector('[data-home-address]');
    var addressGroup = addressInput ? addressInput.closest('.form-group') : null;
    if (nameField) nameField.textContent = label.dataset.locationName || '-';
    if (priceField) priceField.textContent = label.dataset.locationPrice || '-';
    if (addressGroup) {
        addressGroup.style.display = input.value === 'home' ? '' : 'none';
        addressInput.required = input.value === 'home';
    }
}

async function replaceBookingShellFromResponse(response, pushUrl) {
    var text = await response.text();
    var parser = new DOMParser();
    var doc = parser.parseFromString(text, 'text/html');
    var nextShell = doc.querySelector('[data-booking-shell]');
    var currentShell = document.querySelector('[data-booking-shell]');

    if (!nextShell || !currentShell) {
        window.location.href = response.url || pushUrl;
        return;
    }

    currentShell.replaceWith(nextShell);
    document.title = doc.title || document.title;
    if (pushUrl) window.history.pushState({ bookingStep: true }, '', pushUrl);
    if (typeof lucide !== 'undefined') lucide.createIcons();
    initBookingFlow(nextShell);
    nextShell.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

document.addEventListener('submit', function (event) {
    var form = event.target.closest('form[data-booking-step-form]');
    if (!form) return;

    event.preventDefault();
    var shell = form.closest('[data-booking-shell]');
    var submitter = event.submitter || shell.querySelector('[type="submit"][form="' + form.id + '"]') || form.querySelector('[type="submit"]');
    if (submitter) submitter.disabled = true;
    if (shell) shell.classList.add('is-loading');

    fetch(form.action, {
        method: form.method || 'POST',
        body: new FormData(form),
        credentials: 'same-origin',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'text/html'
        }
    }).then(function (response) {
        return replaceBookingShellFromResponse(response, response.url);
    }).catch(function () {
        form.submit();
    }).finally(function () {
        if (submitter) submitter.disabled = false;
        var freshShell = document.querySelector('[data-booking-shell]');
        if (freshShell) freshShell.classList.remove('is-loading');
    });
});

document.addEventListener('click', function (event) {
    var serviceCard = event.target.closest('[data-svc-label]');
    if (serviceCard) syncServiceCard(serviceCard);

    var timeSlot = event.target.closest('[data-time-slot]');
    if (timeSlot) syncTimeSlot(timeSlot);

    var locationOption = event.target.closest('[data-loc-label]');
    if (locationOption) syncLocationOption(locationOption);
});

document.addEventListener('click', function (event) {
    var link = event.target.closest('a[data-booking-step-link]');
    if (!link || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    event.preventDefault();
    var shell = link.closest('[data-booking-shell]');
    if (shell) shell.classList.add('is-loading');
    fetch(link.href, {
        credentials: 'same-origin',
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' }
    }).then(function (response) {
        return replaceBookingShellFromResponse(response, response.url || link.href);
    }).catch(function () {
        window.location.href = link.href;
    });
});

document.addEventListener('click', function (event) {
    var link = event.target.closest('a');
    if (!isPublicPjaxLink(link)) return;
    if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.defaultPrevented) return;

    event.preventDefault();
    navigateMain(link.href, true).catch(function () {
        window.location.href = link.href;
    });
});

window.addEventListener('popstate', function () {
    if (!document.querySelector('[data-booking-shell]')) return;
    fetch(window.location.href, {
        credentials: 'same-origin',
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' }
    }).then(function (response) {
        return replaceBookingShellFromResponse(response, null);
    }).catch(function () {
        window.location.reload();
    });
});

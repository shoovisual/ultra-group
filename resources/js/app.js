import './lucide';
import $ from 'jquery';
import slick from 'slick-carousel';

// Bootstrap Icons
import 'bootstrap-icons/font/bootstrap-icons.css';

const whenImageSettles = (img, done) => {
    if (img.complete) {
        done();

        return;
    }

    img.addEventListener('load', done, { once: true });
    img.addEventListener('error', done, { once: true });
};

document.addEventListener('DOMContentLoaded', () => {
    const attachSlick = typeof slick === 'function' ? slick : slick.default;
    attachSlick(window, $);
    const toggle = document.querySelector('[data-menu-toggle]');
    const menu = document.querySelector('[data-menu]');

    const setMenu = (open) => {
        menu?.classList.toggle('is-open', open);
        toggle?.setAttribute('aria-expanded', open ? 'true' : 'false');
    };

    toggle?.addEventListener('click', () => {
        setMenu(!menu?.classList.contains('is-open'));
    });

    menu?.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            setMenu(false);
            menu.querySelectorAll('details[open]').forEach((details) => details.removeAttribute('open'));
        });
    });

    const catalog = document.querySelector('[data-catalog]');

    if (catalog) {
        const cards = [...catalog.querySelectorAll('[data-product]')];
        const grid = catalog.querySelector('[data-product-grid]');
        const search = catalog.querySelector('[data-product-search]');
        const sort = catalog.querySelector('[data-product-sort]');
        const count = catalog.querySelector('[data-product-count]');
        const empty = catalog.querySelector('[data-product-empty]');
        const selectedCount = catalog.querySelector('[data-selected-count]');
        let category = 'all';

        const applyCatalog = () => {
            const query = search.value.trim().toLowerCase();
            const visible = cards.filter((card) => {
                const matchesCategory = category === 'all' || card.dataset.category === category;
                const matchesQuery = card.dataset.name.includes(query);

                return matchesCategory && matchesQuery;
            });

            visible.sort((a, b) => {
                if (sort.value === 'price-asc') {
                    return Number(a.dataset.price) - Number(b.dataset.price);
                }

                if (sort.value === 'price-desc') {
                    return Number(b.dataset.price) - Number(a.dataset.price);
                }

                return Number(a.dataset.index) - Number(b.dataset.index);
            });

            cards.forEach((card) => {
                card.hidden = true;
            });
            visible.forEach((card, index) => {
                card.hidden = false;
                grid.append(card);

                if (!card.classList.contains('is-in')) {
                    card.style.transitionDelay = index === 0 ? '' : `${Math.min(index, 5) * 80}ms`;
                }
            });
            count.textContent = String(visible.length);
            empty.hidden = visible.length > 0;
        };

        catalog.querySelectorAll('[data-category-filter]').forEach((button) => {
            button.addEventListener('click', () => {
                category = button.dataset.categoryFilter;
                catalog.querySelectorAll('[data-category-filter]').forEach((item) => {
                    item.classList.toggle('is-active', item === button);
                });
                applyCatalog();
            });
        });

        search.addEventListener('input', applyCatalog);
        sort.addEventListener('change', applyCatalog);
        catalog.querySelectorAll('[data-select-product]').forEach((box) => {
            box.addEventListener('change', () => {
                selectedCount.textContent = String(catalog.querySelectorAll('[data-select-product]:checked').length);
            });
        });
    }

    document.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-copy-code]');

        if (!button) {
            return;
        }

        const code = button.dataset.copyCode;
        let copied = false;

        try {
            await navigator.clipboard.writeText(code);
            copied = true;
        } catch {
            try {
                const field = document.createElement('textarea');
                field.value = code;
                field.setAttribute('readonly', '');
                field.style.position = 'fixed';
                field.style.left = '-9999px';
                document.body.append(field);
                field.select();
                copied = document.execCommand('copy');
                field.remove();
            } catch {
                copied = false;
            }
        }

        const status = button.querySelector('[data-copy-status]');

        if (copied && status) {
            status.textContent = 'Copied';
            window.setTimeout(() => {
                status.textContent = '';
            }, 1500);
        }
    });

    const quoteDialog = document.querySelector('[data-product-quote]');

    if (quoteDialog) {
        const quoteForm = quoteDialog.querySelector('[data-product-quote-form]');
        const quoteFields = quoteDialog.querySelector('[data-quote-fields]');
        const quoteSuccess = quoteDialog.querySelector('[data-quote-success]');
        const quoteName = quoteDialog.querySelector('[data-quote-product-name]');
        const quoteImage = quoteDialog.querySelector('[data-quote-product-image]');
        const quoteQuantities = quoteDialog.querySelector('[data-quote-quantities]');
        const quoteSuccessName = quoteDialog.querySelector('[data-quote-success-name]');
        const quoteSlug = quoteDialog.querySelector('[data-quote-product-slug]');
        const quoteError = quoteDialog.querySelector('[data-quote-error]');
        const quoteReference = quoteDialog.querySelector('[data-quote-reference]');
        const quoteSubmit = quoteForm.querySelector('[type="submit"]');
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
        const fieldClass = 'mt-1.5 h-11 w-full border border-[#e4e2dc] bg-white px-3 text-sm outline-none placeholder:text-[#a3a097] focus:border-ink';

        const openQuote = (button) => {
            const productName = button.dataset.quoteName;
            let varieties = [];

            try {
                varieties = JSON.parse(button.dataset.quoteVarieties || '[]');
            } catch {
                varieties = [];
            }

            quoteName.textContent = productName;
            quoteSuccessName.textContent = productName;
            quoteImage.src = button.dataset.quoteImage;
            quoteImage.alt = productName;
            quoteForm.reset();
            if (quoteSlug) {
                quoteSlug.value = button.dataset.quoteSlug || '';
            }
            if (quoteError) {
                quoteError.hidden = true;
                quoteError.textContent = '';
            }
            quoteFields.hidden = false;
            quoteSuccess.hidden = true;
            quoteQuantities.replaceChildren();

            if (varieties.length) {
                const group = document.createElement('fieldset');
                const legend = document.createElement('legend');
                legend.className = 'text-sm font-medium';
                legend.textContent = 'Quantity';
                group.append(legend);

                const list = document.createElement('div');
                list.className = 'mt-2 border-b border-line';
                varieties.forEach((variety) => {
                    const label = document.createElement('label');
                    label.className = 'flex items-center justify-between gap-4 border-t border-line py-3 text-sm';
                    const title = document.createElement('span');
                    title.textContent = variety;
                    const input = document.createElement('input');
                    input.type = 'number';
                    input.name = `quantities[${variety}]`;
                    input.dataset.varietyQuantity = '';
                    input.min = '0';
                    input.inputMode = 'numeric';
                    input.placeholder = '0';
                    input.setAttribute('aria-label', `Quantity for ${variety}`);
                    input.className = 'h-11 w-28 border border-[#e4e2dc] bg-white px-3 text-sm outline-none focus:border-ink';
                    label.append(title, input);
                    list.append(label);
                });
                group.append(list);
                quoteQuantities.append(group);
            } else {
                const label = document.createElement('label');
                label.className = 'block text-sm font-medium';
                label.append('Quantity *');
                const input = document.createElement('input');
                input.type = 'number';
                input.name = 'quantity';
                input.required = true;
                input.min = '1';
                input.inputMode = 'numeric';
                input.placeholder = 'How many do you need?';
                input.className = fieldClass;
                label.append(input);
                quoteQuantities.append(label);
            }

            if (!quoteDialog.open) {
                const root = document.scrollingElement;
                const previous = root.style.scrollBehavior;
                const scrollY = root.scrollTop;
                root.style.scrollBehavior = 'auto';
                quoteDialog.showModal();
                root.scrollTop = scrollY;
                root.style.scrollBehavior = previous;
                document.documentElement.style.overflow = 'hidden';
            }
        };

        quoteDialog.addEventListener('close', () => {
            document.documentElement.style.overflow = '';
        });

        document.addEventListener('click', (event) => {
            const button = event.target.closest('[data-quote-open]');

            if (button) {
                openQuote(button);
            }
        });

        quoteDialog.querySelectorAll('[data-quote-close]').forEach((button) => {
            button.addEventListener('click', () => quoteDialog.close());
        });

        quoteDialog.addEventListener('click', (event) => {
            const rect = quoteDialog.getBoundingClientRect();
            const inside = event.clientX >= rect.left && event.clientX <= rect.right && event.clientY >= rect.top && event.clientY <= rect.bottom;

            if (!inside) {
                quoteDialog.close();
            }
        });

        const showQuoteError = (message) => {
            if (!quoteError) {
                return;
            }

            quoteError.textContent = message;
            quoteError.hidden = false;
        };

        quoteForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            const varietyInputs = [...quoteForm.querySelectorAll('[data-variety-quantity]')];

            if (varietyInputs.length) {
                const total = varietyInputs.reduce((sum, input) => sum + Number(input.value || 0), 0);

                if (total < 1) {
                    varietyInputs[0].setCustomValidity('Enter a quantity for at least one option.');
                    varietyInputs[0].reportValidity();
                    varietyInputs[0].addEventListener('input', () => varietyInputs[0].setCustomValidity(''), { once: true });

                    return;
                }
            }

            if (quoteError) {
                quoteError.hidden = true;
            }
            if (quoteSubmit) {
                quoteSubmit.disabled = true;
            }

            try {
                const response = await fetch(quoteForm.action, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' },
                    body: new FormData(quoteForm),
                });
                const payload = await response.json().catch(() => ({}));

                if (!response.ok) {
                    const firstError = payload.errors ? Object.values(payload.errors).flat()[0] : null;
                    showQuoteError(firstError || payload.message || 'We could not send that request. Please try again.');

                    return;
                }

                if (quoteReference) {
                    quoteReference.textContent = payload.reference || '';
                }
                quoteFields.hidden = true;
                quoteSuccess.hidden = false;
            } catch {
                showQuoteError('We could not reach the server. Please check your connection and try again.');
            } finally {
                if (quoteSubmit) {
                    quoteSubmit.disabled = false;
                }
            }
        });
    }

    document.querySelectorAll('[data-tabs]').forEach((root) => {
        const tabs = [...root.querySelectorAll('[data-tab]')];
        const panels = [...root.querySelectorAll('[data-panel]')];
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let current = panels.find((panel) => panel.classList.contains('is-active'))?.dataset.panel ?? panels[0]?.dataset.panel;
        let timer = 0;

        const show = (id) => {
            if (!id || (id === current && !timer)) {
                return;
            }

            tabs.forEach((tab) => {
                const active = tab.dataset.tab === id;
                tab.classList.toggle('is-active', active);
                tab.setAttribute('aria-selected', active ? 'true' : 'false');
            });

            panels.forEach((panel) => {
                if (panel.dataset.panel === current) {
                    panel.classList.remove('is-active');
                }
                panel.setAttribute('aria-hidden', 'true');
            });

            window.clearTimeout(timer);
            timer = window.setTimeout(() => {
                panels.forEach((panel) => {
                    const active = panel.dataset.panel === id;
                    panel.classList.toggle('is-active', active);
                    panel.setAttribute('aria-hidden', active ? 'false' : 'true');
                });
                current = id;
                timer = 0;
            }, reduceMotion ? 0 : 180);
        };

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => show(tab.dataset.tab));
        });
    });

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const reveals = [...document.querySelectorAll('.reveal')];

    reveals.forEach((el) => {
        const group = [...el.parentElement?.children ?? []].filter((child) => child.classList.contains('reveal'));
        const index = group.indexOf(el);

        if (group.length > 1 && index > 0) {
            el.style.transitionDelay = `${Math.min(index, 5) * 80}ms`;
        }
    });

    if (reduceMotion || !('IntersectionObserver' in window)) {
        reveals.forEach((el) => el.classList.add('is-in'));
    } else {
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                entry.target.classList.add('is-in');
                revealObserver.unobserve(entry.target);
            });
        }, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });

        reveals.forEach((el) => revealObserver.observe(el));
    }

    const viewLoads = new Map();
    const viewObserver = 'IntersectionObserver' in window
        ? new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                const start = viewLoads.get(entry.target);
                viewObserver.unobserve(entry.target);
                viewLoads.delete(entry.target);
                start?.();
            });
        }, { rootMargin: '0px', threshold: 0.01 })
        : null;

    const whenInView = (el, start) => {
        if (!viewObserver) {
            start();

            return;
        }

        viewLoads.set(el, start);
        viewObserver.observe(el);
    };

    document.querySelectorAll('[data-lazy], [data-card-photo]').forEach((img) => {
        const settle = () => {
            img.closest('.lazy-frame')?.classList.add('is-clear');
            img.closest('[data-product]')?.classList.remove('is-skeleton');
        };

        const start = () => {
            if (img.dataset.src && img.getAttribute('src') !== img.dataset.src) {
                img.src = img.dataset.src;
            }

            whenImageSettles(img, settle);
        };

        if (img.dataset.src && !img.getAttribute('src')) {
            whenInView(img.closest('.lazy-frame') || img.closest('[data-product]') || img, start);

            return;
        }

        start();
    });

    const hero = document.querySelector('.hero-slider');

    if (hero) {
        $(hero).slick({
            dots: true,
            arrows: true,
            infinite: true,
            fade: true,
            speed: reduceMotion ? 0 : 700,
            cssEase: 'ease-in-out',
            autoplay: !reduceMotion,
            autoplaySpeed: 5500,
            pauseOnHover: true,
            pauseOnFocus: true,
            adaptiveHeight: false,
            prevArrow: '<button type="button" class="slick-prev" aria-label="Previous slide"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg></button>',
            nextArrow: '<button type="button" class="slick-next" aria-label="Next slide"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></button>',
        });
    }
});

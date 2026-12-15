import Quill from 'quill';
import 'quill/dist/quill.snow.css';

document.addEventListener('DOMContentLoaded', () => {
    initHeader();
    initMobileNav();
    initDropdowns();
    initSlider();
    initCounters();
    initReveal();
    initAccordions();
    initCookies();
    initBackToTop();
    initEditors();
    initConfirm();
    initImagePreview();
    initMediaPicker();
    initAdminSidebar();
    initTestimonialSlider();
    initVideoModals();
    initImageModals();
});

function initTestimonialSlider() {
    document.querySelectorAll('[data-testimonial-slider]').forEach((slider) => {
        const track = slider.querySelector('.no-scrollbar');
        if (!track) return;
        const slides = [...track.children];
        const dots = [...slider.querySelectorAll('[data-testimonial-dot]')];
        if (slides.length < 2) return;

        let current = 0;
        let timer = null;
        let scrollTimeout;

        const slideLeft = (index) =>
            slides[index].getBoundingClientRect().left - track.getBoundingClientRect().left + track.scrollLeft;

        const updateDots = () => {
            dots.forEach((dot, i) => {
                dot.classList.toggle('is-active', i === current);
                dot.setAttribute('aria-current', i === current ? 'true' : 'false');
            });
        };

        const goTo = (index) => {
            current = ((index % slides.length) + slides.length) % slides.length;
            track.scrollTo({ left: slideLeft(current), behavior: 'smooth' });
            updateDots();
        };

        const start = () => {
            stop();
            timer = setInterval(() => goTo(current + 1), 6000);
        };

        const stop = () => {
            if (timer) clearInterval(timer);
            timer = null;
        };

        dots.forEach((dot, i) => {
            dot.addEventListener('click', () => {
                goTo(i);
                start();
            });
        });

        track.addEventListener('scroll', () => {
            clearTimeout(scrollTimeout);
            scrollTimeout = setTimeout(() => {
                const index = Math.round(track.scrollLeft / slides[0].getBoundingClientRect().width);
                if (index !== current && index >= 0 && index < slides.length) {
                    current = index;
                    updateDots();
                }
            }, 80);
        }, { passive: true });

        slider.addEventListener('mouseenter', stop);
        slider.addEventListener('mouseleave', start);

        updateDots();
        start();
    });
}

function initHeader() {
    const header = document.querySelector('[data-header]');
    if (!header) return;
    const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 20);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
}

function initMobileNav() {
    document.querySelectorAll('[data-mobile-toggle]').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const target = document.querySelector(btn.dataset.mobileToggle);
            target?.classList.toggle('hidden');
            document.body.classList.toggle('overflow-hidden');
        });
    });

    document.addEventListener('click', (e) => {
        const menu = document.querySelector('#mobile-menu');
        if (!menu || menu.classList.contains('hidden')) return;
        if (menu.contains(e.target)) return;
        menu.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    });
}

function initDropdowns() {
    document.querySelectorAll('[data-dropdown]').forEach((wrap) => {
        const trigger = wrap.querySelector('[data-dropdown-trigger]');
        const menu = wrap.querySelector('[data-dropdown-menu]');
        if (!trigger || !menu) return;
        trigger.addEventListener('click', (e) => {
            e.preventDefault();
            menu.classList.toggle('hidden');
        });
        document.addEventListener('click', (e) => {
            if (!wrap.contains(e.target)) menu.classList.add('hidden');
        });
    });
}

function initSlider() {
    document.querySelectorAll('[data-slider]').forEach((slider) => {
        const slides = [...slider.querySelectorAll('[data-slide]')];
        if (slides.length < 2) return;
        let index = 0;
        const show = (i) => {
            slides.forEach((s, k) => s.classList.toggle('opacity-0', k !== i));
            slides.forEach((s, k) => s.classList.toggle('pointer-events-none', k !== i));
        };
        show(0);
        setInterval(() => {
            index = (index + 1) % slides.length;
            show(index);
        }, 6000);
    });
}

function initCounters() {
    const counters = document.querySelectorAll('[data-counter]');
    if (!counters.length) return;
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            const el = entry.target;
            const target = parseFloat(el.dataset.counter);
            const duration = 1500;
            const start = performance.now();
            const step = (now) => {
                const progress = Math.min((now - start) / duration, 1);
                const value = Math.floor(progress * target);
                el.textContent = value.toLocaleString('fr-FR');
                if (progress < 1) requestAnimationFrame(step);
                else el.textContent = target.toLocaleString('fr-FR');
            };
            requestAnimationFrame(step);
            observer.unobserve(el);
        });
    }, { threshold: 0.4 });
    counters.forEach((c) => observer.observe(c));
}

function initReveal() {
    const items = document.querySelectorAll('.reveal');
    if (!items.length) return;
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });
    items.forEach((i) => observer.observe(i));
}

function initAccordions() {
    document.querySelectorAll('[data-accordion-trigger]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const body = trigger.nextElementSibling;
            body?.classList.toggle('open');
            trigger.querySelector('[data-accordion-icon]')?.classList.toggle('rotate-180');
        });
    });
}

function initCookies() {
    const banner = document.querySelector('[data-cookie-banner]');
    if (!banner) return;
    if (localStorage.getItem('tauf_cookie_consent')) {
        banner.remove();
        return;
    }
    banner.classList.remove('hidden');

    const saveConsent = (value) => {
        localStorage.setItem('tauf_cookie_consent', value);
        banner.remove();
    };

    banner.querySelector('[data-cookie-accept]')?.addEventListener('click', () => saveConsent('accepted'));
    banner.querySelector('[data-cookie-refuse]')?.addEventListener('click', () => saveConsent('refused'));
}

function initBackToTop() {
    const btn = document.querySelector('[data-back-to-top]');
    if (!btn) return;
    window.addEventListener('scroll', () => {
        btn.classList.toggle('opacity-0', window.scrollY < 400);
        btn.classList.toggle('pointer-events-none', window.scrollY < 400);
    }, { passive: true });
    btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
}

function initEditors() {
    document.querySelectorAll('[data-editor]').forEach((el) => {
        const input = document.querySelector(el.dataset.editor);
        if (!input) return;
        const quill = new Quill(el, {
            theme: 'snow',
            modules: {
                toolbar: [
                    [{ header: [2, 3, 4, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ list: 'ordered' }, { list: 'bullet' }],
                    ['blockquote', 'link'],
                    [{ align: [] }],
                    ['clean'],
                ],
            },
        });
        if (input.value) quill.clipboard.dangerouslyPasteHTML(input.value);
        quill.on('text-change', () => {
            const html = quill.root.innerHTML;
            input.value = html === '<p><br></p>' ? '' : html;
        });
    });
}

function initConfirm() {
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (!window.confirm(form.dataset.confirm)) e.preventDefault();
        });
    });
}

function initImagePreview() {
    document.querySelectorAll('[data-image-input]').forEach((input) => {
        input.addEventListener('change', () => {
            const preview = document.querySelector(input.dataset.imageInput);
            if (!preview) return;

            if (input.files?.[0]) {
                preview.src = URL.createObjectURL(input.files[0]);
                preview.classList.remove('hidden');

                const hidden = input.dataset.imageValue ? document.querySelector(input.dataset.imageValue) : null;
                if (hidden) {
                    hidden.value = '';
                }
            }
        });
    });
}

function initMediaPicker() {
    const modal = document.querySelector('[data-media-picker-modal]');
    if (!modal) return;

    const grid = modal.querySelector('[data-media-picker-grid]');
    const search = modal.querySelector('[data-media-picker-search]');
    const count = modal.querySelector('[data-media-picker-count]');
    const placeholder = document.querySelector('meta[name="image-placeholder"]')?.content || '';
    let current = null;
    let images = [];

    const setPreview = (src) => {
        if (!current?.preview) return;

        const preview = document.querySelector(current.preview);
        if (!preview) return;

        preview.src = src || placeholder;
        preview.closest('a')?.setAttribute('href', src || placeholder);
    };

    const open = (trigger) => {
        current = {
            target: trigger.dataset.mediaTarget,
            preview: trigger.dataset.mediaPreview,
        };

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';

        if (search) {
            search.value = '';
            requestAnimationFrame(() => search.focus());
        }

        load(trigger.dataset.mediaLibrary);
    };

    const close = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
        current = null;
    };

    const render = () => {
        if (!grid) return;

        const term = (search?.value || '').toLowerCase().trim();
        const visible = images.filter((image) =>
            !term ||
            String(image.title || '').toLowerCase().includes(term) ||
            String(image.path || '').toLowerCase().includes(term)
        );

        if (visible.length === 0) {
            grid.innerHTML = '<p class="col-span-full py-10 text-center text-sm text-tauf-gray">Aucune image trouvée.</p>';
        } else {
            grid.innerHTML = visible.map((image) => `
                <button type="button"
                    class="group overflow-hidden rounded-xl border border-gray-100 bg-white text-left transition hover:border-tauf-green hover:shadow-md"
                    data-media-choice
                    data-path="${String(image.path).replace(/"/g, '&quot;')}"
                    data-url="${String(image.url).replace(/"/g, '&quot;')}">
                    <img src="${String(image.url).replace(/"/g, '&quot;')}" alt="${String(image.alt || '').replace(/"/g, '&quot;')}" class="h-28 w-full object-cover">
                    <span class="block truncate px-2 py-1.5 text-[11px] font-semibold text-tauf-ink">${String(image.title || '').replace(/</g, '&lt;')}</span>
                </button>
            `).join('');
        }

        if (count) {
            count.textContent = `${visible.length} image(s)`;
        }
    };

    const load = async (url) => {
        if (!url || !grid) return;

        grid.innerHTML = '<p class="col-span-full py-10 text-center text-sm text-tauf-gray">Chargement des images…</p>';

        try {
            const response = await fetch(url, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
            });

            if (!response.ok) throw new Error(`Erreur ${response.status}`);

            const data = await response.json();
            images = Array.isArray(data.images) ? data.images : [];
            render();
        } catch (error) {
            grid.innerHTML = '<p class="col-span-full py-10 text-center text-sm text-red-600">Impossible de charger la médiathèque.</p>';
        }
    };

    document.querySelectorAll('[data-media-picker]').forEach((trigger) => {
        trigger.addEventListener('click', () => open(trigger));
    });

    modal.querySelector('[data-media-picker-close]')?.addEventListener('click', close);
    modal.querySelector('[data-media-picker-backdrop]')?.addEventListener('click', close);

    modal.addEventListener('click', (event) => {
        const choice = event.target.closest('[data-media-choice]');
        if (!choice || !current) return;

        const hidden = current.target ? document.querySelector(current.target) : null;
        if (hidden) {
            hidden.value = choice.dataset.path;
        }

        const field = hidden?.closest('[data-image-field]');
        const file = field?.querySelector('[data-image-input]');
        if (file) {
            file.value = '';
        }

        setPreview(choice.dataset.url);
        close();
    });

    search?.addEventListener('input', render);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
            close();
        }
    });
}

function initVideoModals() {
    const overlay = document.querySelector('[data-video-modal-overlay]');
    if (!overlay) return;

    const frame = overlay.querySelector('[data-video-frame]');
    const titleEl = overlay.querySelector('[data-video-title]');
    const closeBtn = overlay.querySelector('[data-video-modal-close]');
    let lastFocus = null;

    const youtubeId = (url) => {
        const match = url.match(/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([\w-]{6,})/);
        return match ? match[1] : null;
    };

    const open = (src, title) => {
        lastFocus = document.activeElement;
        titleEl.textContent = title || '';
        frame.innerHTML = '';

        const ytId = youtubeId(src);
        if (ytId) {
            frame.innerHTML = `<iframe class="aspect-video w-full" src="https://www.youtube.com/embed/${ytId}?autoplay=1&rel=0" title="${title || 'Vidéo'}" allow="autoplay; encrypted-media; fullscreen" allowfullscreen></iframe>`;
        } else {
            const video = document.createElement('video');
            video.className = 'aspect-video w-full';
            video.controls = true;
            video.playsInline = true;
            video.autoplay = true;
            video.preload = 'metadata';
            video.src = src;
            // Cacher le bouton de téléchargement et les contrôles téléchargeables
            video.setAttribute('controlslist', 'nodownload noplaybackrate');
            video.disablePictureInPicture = true;
            video.disableRemotePlayback = true;
            frame.appendChild(video);
        }

        overlay.classList.remove('hidden');
        overlay.classList.add('flex');
        document.body.classList.add('overflow-hidden');
        closeBtn.focus();
    };

    const close = () => {
        const video = frame.querySelector('video');
        if (video) video.pause();
        frame.innerHTML = '';
        overlay.classList.add('hidden');
        overlay.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
        lastFocus?.focus();
    };

    document.querySelectorAll('[data-video-modal]').forEach((trigger) => {
        trigger.addEventListener('click', () => open(trigger.dataset.videoModal, trigger.dataset.videoTitle));
    });

    closeBtn.addEventListener('click', close);
    // Bloquer "Enregistrer la vidéo sous…" via le clic droit dans le lecteur
    frame.addEventListener('contextmenu', (e) => e.preventDefault());
    overlay.addEventListener('click', (e) => {
        if (e.target === overlay) close();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !overlay.classList.contains('hidden')) close();
    });
}

function initImageModals() {
    const overlay = document.querySelector('[data-image-modal-overlay]');
    if (!overlay) return;

    const image = overlay.querySelector('[data-image-modal-target]');
    const titleEl = overlay.querySelector('[data-image-modal-title]');
    const closeBtn = overlay.querySelector('[data-image-modal-close]');
    let lastFocus = null;

    const open = (src, title) => {
        if (!src) return;

        lastFocus = document.activeElement;
        image.src = src;
        image.alt = title || 'Aperçu de l’image';

        if (titleEl) {
            titleEl.textContent = title || '';
            titleEl.classList.toggle('hidden', !title);
        }

        overlay.classList.remove('hidden');
        overlay.classList.add('flex');
        document.body.classList.add('overflow-hidden');
        closeBtn.focus();
    };

    const close = () => {
        image.src = '';
        overlay.classList.add('hidden');
        overlay.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
        lastFocus?.focus();
    };

    document.querySelectorAll('[data-image-modal]').forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            open(trigger.dataset.imageModal, trigger.dataset.imageTitle);
        });
    });

    closeBtn.addEventListener('click', close);
    overlay.addEventListener('click', (event) => {
        if (event.target === overlay) close();
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !overlay.classList.contains('hidden')) close();
    });
}

function initAdminSidebar() {
    const sidebar = document.getElementById('admin-sidebar');
    const overlay = document.querySelector('[data-sidebar-overlay]');
    if (!sidebar) return;

    const open = () => {
        sidebar.classList.remove('-translate-x-full');
        overlay?.classList.remove('hidden');
    };
    const close = () => {
        sidebar.classList.add('-translate-x-full');
        overlay?.classList.add('hidden');
    };

    document.querySelectorAll('[data-sidebar-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            sidebar.classList.contains('-translate-x-full') ? open() : close();
        });
    });
    overlay?.addEventListener('click', close);
}

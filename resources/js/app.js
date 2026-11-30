import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    initControlGlitch();
    initHeroSlider();
    initMobileMenus();
    initMediaViewer();
    initModals();
    initAdminGameForm();
});

function initControlGlitch() {
    const selector = 'a, button, [role="button"], summary, label[for], input[type="button"], input[type="submit"], input[type="reset"], input[type="checkbox"], input[type="radio"]';
    const motionPreference = window.matchMedia('(prefers-reduced-motion: no-preference)');

    if (!motionPreference.matches) return;

    const trigger = (element) => {
        element.classList.remove('persona-control-glitch');
        void element.offsetWidth;
        element.classList.add('persona-control-glitch');

        window.setTimeout(() => {
            element.classList.remove('persona-control-glitch');
        }, 260);
    };

    document.addEventListener('pointerdown', (event) => {
        const control = event.target instanceof Element ? event.target.closest(selector) : null;
        if (control) trigger(control);
    }, true);

    document.addEventListener('keydown', (event) => {
        if (event.repeat || !['Enter', ' '].includes(event.key)) return;

        const control = event.target instanceof Element ? event.target.closest(selector) : null;
        if (control) trigger(control);
    }, true);
}

function initHeroSlider() {
    const slider = document.querySelector('[data-hero-slider]');
    if (!slider) return;

    const track = slider.querySelector('[data-slider-track]');
    const slides = slider.querySelectorAll('[data-slide]');
    const dots = slider.querySelectorAll('[data-slider-dot]');
    const prevBtn = slider.querySelector('[data-slider-prev]');
    const nextBtn = slider.querySelector('[data-slider-next]');
    const total = slides.length;

    if (!track || total === 0) return;

    let current = 0;

    const update = (index) => {
        current = ((index % total) + total) % total;
        track.style.transform = `translateX(-${current * 100}%)`;

        dots.forEach((dot, idx) => {
            if (idx === current) {
                dot.classList.remove('w-[8px]', 'bg-[#56707f]');
                dot.classList.add('w-[24px]', 'bg-[#c58b57]');
                dot.setAttribute('aria-current', 'true');
            } else {
                dot.classList.remove('w-[24px]', 'bg-[#c58b57]');
                dot.classList.add('w-[8px]', 'bg-[#56707f]');
                dot.removeAttribute('aria-current');
            }
        });
    };

    prevBtn?.addEventListener('click', () => update(current - 1));
    nextBtn?.addEventListener('click', () => update(current + 1));
    dots.forEach((dot, idx) => {
        dot.addEventListener('click', () => update(idx));
    });

    update(0);
}

function initMobileMenus() {
    document.querySelectorAll('[data-mobile-menu-open]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-mobile-menu-open');
            const menu = document.getElementById(targetId);
            if (menu) {
                menu.classList.remove('hidden');
                menu.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            }
        });
    });

    document.querySelectorAll('[data-mobile-menu-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-mobile-menu-close');
            const menu = document.getElementById(targetId);
            if (menu) {
                menu.classList.add('hidden');
                menu.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }
        });
    });
}

function initMediaViewer() {
    const stage = document.querySelector('[data-media-stage]');
    if (!stage) return;

    const thumbs = document.querySelectorAll('[data-media-thumb]');
    thumbs.forEach((thumb) => {
        thumb.addEventListener('click', () => {
            const type = thumb.getAttribute('data-media-type');
            const src = thumb.getAttribute('data-media-src');
            const alt = thumb.getAttribute('data-media-alt') || '';

            thumbs.forEach((t) => t.classList.remove('ring-2', 'ring-[#c58b57]'));
            thumb.classList.add('ring-2', 'ring-[#c58b57]');

            if (type === 'video' && src) {
                const video = document.createElement('video');
                const source = document.createElement('source');
                video.controls = true;
                video.autoplay = true;
                video.className = 'h-full w-full rounded-[4px] bg-[#101820] object-contain';
                source.src = src;
                video.append(source, document.createTextNode('Browser Anda tidak mendukung pemutaran video.'));
                stage.replaceChildren(video);
            } else if (src) {
                const image = document.createElement('img');
                image.src = src;
                image.alt = alt;
                image.className = 'h-full w-full rounded-[4px] object-contain';
                stage.replaceChildren(image);
            }
        });
    });
}

function initModals() {
    document.querySelectorAll('[data-open-delete-game]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const modal = document.getElementById('modal-delete-game');
            if (!modal) return;

            const title = btn.getAttribute('data-game-title') || '';
            const action = btn.getAttribute('data-delete-action') || '';

            const titleEl = modal.querySelector('[data-delete-game-title]');
            const formEl = modal.querySelector('form');

            if (titleEl) titleEl.textContent = title;
            if (formEl) formEl.setAttribute('action', action);

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });
    });

    document.querySelectorAll('[data-open-edit-category]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const modal = document.getElementById('modal-edit-category');
            if (!modal) return;

            const name = btn.getAttribute('data-category-name') || '';
            const desc = btn.getAttribute('data-category-description') || '';
            const action = btn.getAttribute('data-update-action') || '';

            const formEl = modal.querySelector('form');
            const nameInput = modal.querySelector('input[name="name"]');
            const descInput = modal.querySelector('input[name="description"]');

            if (formEl) formEl.setAttribute('action', action);
            if (nameInput) nameInput.value = name;
            if (descInput) descInput.value = desc;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });
    });

    document.querySelectorAll('[data-open-delete-category]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const modal = document.getElementById('modal-delete-category');
            if (!modal) return;

            const action = btn.getAttribute('data-delete-action') || '';
            const formEl = modal.querySelector('form');

            if (formEl) formEl.setAttribute('action', action);

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });
    });

    document.querySelectorAll('[data-close-modal]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const modal = btn.closest('[data-modal]');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        });
    });

    document.querySelectorAll('[data-modal]').forEach((modal) => {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        });
    });
}

function initAdminGameForm() {
    const coverInput = document.querySelector('[data-cover-input]');
    const coverPreview = document.querySelector('[data-cover-preview]');
    const coverLabel = document.querySelector('[data-cover-label]');

    if (coverInput) {
        coverInput.addEventListener('change', () => {
            const file = coverInput.files?.[0];
            if (!file) return;
            if (coverLabel) coverLabel.textContent = file.name;
            if (coverPreview && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = (ev) => {
                    const image = document.createElement('img');
                    image.src = ev.target.result;
                    image.alt = 'Preview cover';
                    image.className = 'h-[96px] w-auto rounded-[4px] object-cover';
                    coverPreview.replaceChildren(image);
                };
                reader.readAsDataURL(file);
            }
        });
    }

    const mediaInput = document.querySelector('[data-media-input]');
    const mediaLabel = document.querySelector('[data-media-label]');
    const mediaEmpty = document.querySelector('[data-media-empty]');
    const mediaPreview = document.querySelector('[data-media-preview]');
    if (mediaInput && mediaLabel && mediaEmpty && mediaPreview) {
        let previewUrls = [];

        mediaInput.addEventListener('change', () => {
            previewUrls.forEach((url) => URL.revokeObjectURL(url));
            previewUrls = [];
            mediaPreview.replaceChildren();

            const files = Array.from(mediaInput.files || []);
            const count = files.length;
            if (count === 1) {
                mediaLabel.textContent = files[0].name;
            } else if (count > 1) {
                mediaLabel.textContent = `${count} file dipilih`;
            } else {
                mediaLabel.textContent = 'Pilih gambar';
            }

            files.filter((file) => file.type.startsWith('image/')).forEach((file) => {
                const url = URL.createObjectURL(file);
                previewUrls.push(url);

                const item = document.createElement('div');
                item.className = 'flex flex-col items-center gap-[4px] max-w-[180px] min-w-0';

                const image = document.createElement('img');
                image.src = url;
                image.alt = `Preview ${file.name}`;
                image.className = 'h-[96px] max-w-full w-auto object-contain rounded-[4px]';

                const filename = document.createElement('span');
                filename.textContent = file.name;
                filename.title = file.name;
                filename.className = 'text-[#a7b0b3] text-[11px] truncate';

                item.append(image, filename);
                mediaPreview.append(item);
            });

            if (mediaPreview.childElementCount > 0) {
                mediaPreview.classList.remove('hidden');
                mediaPreview.classList.add('flex');
                mediaEmpty.classList.add('hidden');
            } else {
                mediaPreview.classList.add('hidden');
                mediaPreview.classList.remove('flex');
                mediaEmpty.classList.remove('hidden');
            }
        });
    }
}

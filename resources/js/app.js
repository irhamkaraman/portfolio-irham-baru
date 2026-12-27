import './bootstrap';

// Alpine.js — interaction: mobile menu, filter, modal, theme toggle, toast
import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();

// Lucide icons — replace <i data-lucide="..."> with inline SVG
import { createIcons, icons } from 'lucide';
window.lucideIcons = { createIcons, icons };

// Cropper.js — client-side image cropper by ratio
import Cropper from 'cropperjs';
import 'cropperjs/dist/cropper.css';
window.Cropper = Cropper;

/* ============================================================
   THEME TOGGLE — Polar Night (dark) / Arctic Mist (light)
   ============================================================ */
function applyTheme(theme) {
    const root = document.documentElement;
    root.setAttribute('data-theme', theme);
    localStorage.setItem('theme', theme);
}
window.toggleTheme = function () {
    const current = document.documentElement.getAttribute('data-theme') || 'light';
    applyTheme(current === 'dark' ? 'light' : 'dark');
};
(function initTheme() {
    const stored = localStorage.getItem('theme');
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    applyTheme(stored || (prefersDark ? 'dark' : 'light'));
})();

/* ============================================================
   SCROLL REVEAL — subtle; honors prefers-reduced-motion via CSS
   ============================================================ */
(function initReveal() {
    const els = document.querySelectorAll('.reveal');
    if (!els.length) return;
    if (!('IntersectionObserver' in window)) {
        els.forEach((el) => el.classList.add('is-visible'));
        return;
    }
    const io = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12 }
    );
    els.forEach((el) => io.observe(el));
})();

/* ============================================================
   SNOW ACCENT — ultra-thin, auto-off reduced-motion, toggleable
   ============================================================ */
(function initSnow() {
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduce) return;
    const layer = document.querySelector('.snow-layer');
    if (!layer) return;
    const count = Math.min(28, Math.floor(window.innerWidth / 55));
    for (let i = 0; i < count; i++) {
        const flake = document.createElement('span');
        flake.className = 'flake';
        const size = Math.random() * 3 + 1.5; // 1.5–4.5px — tiny, non-intrusive
        flake.style.width = `${size}px`;
        flake.style.height = `${size}px`;
        flake.style.left = `${Math.random() * 100}%`;
        flake.style.animationDuration = `${Math.random() * 14 + 10}s`; // 10–24s slow
        flake.style.animationDelay = `${Math.random() * 12}s`;
        layer.appendChild(flake);
    }
})();
window.toggleSnow = function () {
    document.body.dataset.snow =
        document.body.dataset.snow === 'off' ? 'on' : 'off';
};

/* ============================================================
   IMAGE CROPPER — Cropper.js by ratio (admin uploads)
   Vanilla JS + data-* attributes. 100% CSP-safe (no eval, no Alpine).
   Works for every [data-cropper] block on the page (7 upload forms).
   ============================================================ */
(function initImageCropper() {
    function ratioNum(ratioStr) {
        const parts = String(ratioStr).split('/').map((p) => parseFloat(p));
        if (parts.length === 2 && parts[0] > 0 && parts[1] > 0) return parts[0] / parts[1];
        return 4 / 3;
    }

    document.querySelectorAll('[data-cropper]').forEach((root) => {
        const input = root.querySelector('[data-cropper-input]');
        const trigger = root.querySelector('[data-cropper-trigger]');
        const placeholder = root.querySelector('[data-cropper-placeholder]');
        const preview = root.querySelector('[data-cropper-preview]');
        const actions = root.querySelector('[data-cropper-actions]');
        const errorEl = root.querySelector('[data-cropper-error]');
        const modal = root.querySelector('[data-cropper-modal]');
        const backdrop = root.querySelector('[data-cropper-backdrop]');
        const cropImg = root.querySelector('[data-cropper-image]');
        const ratio = root.dataset.cropperRatio || '4/3';
        const name = root.dataset.cropperName || 'image';
        const current = root.dataset.cropperCurrent || '';
        const aspect = ratioNum(ratio);

        let cropper = null;
        let currentSrc = '';   // dataURL yang sedang di-preview / di-crop

        function showError(msg) {
            if (!errorEl) return;
            errorEl.textContent = msg;
            errorEl.classList.remove('hidden');
        }
        function clearError() {
            if (errorEl) { errorEl.textContent = ''; errorEl.classList.add('hidden'); }
        }

        function showPreview(src) {
            currentSrc = src;
            if (preview) { preview.src = src; preview.classList.remove('hidden'); }
            if (placeholder) placeholder.classList.add('hidden');
            if (actions) actions.classList.remove('hidden');
            clearError();
        }

        function clearPreview() {
            currentSrc = '';
            if (preview) { preview.removeAttribute('src'); preview.classList.add('hidden'); }
            if (placeholder) placeholder.classList.remove('hidden');
            if (actions) actions.classList.add('hidden');
            if (input) input.value = '';
            clearError();
        }

        function closeModal() {
            if (modal) modal.classList.add('hidden');
            if (cropper) { cropper.destroy(); cropper = null; }
        }

        function openModal() {
            if (!cropImg || !currentSrc) return;
            cropImg.src = currentSrc;
            if (modal) modal.classList.remove('hidden');
            // Cropper.js di-init setelah gambar dimuat & modal tampil
            setTimeout(() => {
                if (cropper) cropper.destroy();
                if (typeof window.Cropper !== 'undefined' && cropImg) {
                    cropper = new window.Cropper(cropImg, {
                        aspectRatio: aspect,
                        viewMode: 1,
                        autoCropArea: 1.0,
                        responsive: true,
                        checkOrientation: false,
                    });
                }
            }, 50);
        }

        // -- Trigger: klik untuk buka file picker --
        if (trigger) {
            trigger.addEventListener('click', () => { if (input) input.click(); });
        }

        // -- Drag & drop file ke area trigger --
        if (trigger) {
            trigger.addEventListener('dragover', (e) => { e.preventDefault(); trigger.classList.add('border-ice'); });
            trigger.addEventListener('dragleave', () => { trigger.classList.remove('border-ice'); });
            trigger.addEventListener('drop', (e) => {
                e.preventDefault();
                trigger.classList.remove('border-ice');
                const file = e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0];
                if (file) handleFile(file);
            });
        }

        function handleFile(file) {
            if (!file) return;
            if (!file.type.startsWith('image/')) {
                showError('File harus berupa gambar.');
                return;
            }
            const reader = new FileReader();
            reader.onload = (e) => showPreview(e.target.result);
            reader.readAsDataURL(file);
        }

        // -- Input change --
        if (input) {
            input.addEventListener('change', (e) => {
                const file = e.target.files && e.target.files[0];
                if (file) handleFile(file);
            });
        }

        // -- Crop & Sesuaikan --
        const cropBtn = root.querySelector('[data-cropper-crop]');
        if (cropBtn) cropBtn.addEventListener('click', openModal);

        // -- Reset --
        const resetBtn = root.querySelector('[data-cropper-reset]');
        if (resetBtn) resetBtn.addEventListener('click', clearPreview);

        // -- Modal: close / cancel / backdrop / escape --
        const closeBtn = root.querySelector('[data-cropper-close]');
        const cancelBtn = root.querySelector('[data-cropper-cancel]');
        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
        if (backdrop) backdrop.addEventListener('click', closeModal);
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) closeModal();
        });

        // -- Rotate & zoom --
        root.querySelectorAll('[data-cropper-rotate]').forEach((btn) => {
            btn.addEventListener('click', () => { if (cropper) cropper.rotate(parseFloat(btn.dataset.cropperRotate)); });
        });
        root.querySelectorAll('[data-cropper-zoom]').forEach((btn) => {
            btn.addEventListener('click', () => { if (cropper) cropper.zoom(parseFloat(btn.dataset.cropperZoom)); });
        });

        // -- Terapkan (apply crop) --
        const applyBtn = root.querySelector('[data-cropper-apply]');
        if (applyBtn) {
            applyBtn.addEventListener('click', () => {
                if (!cropper) return;
                const canvas = cropper.getCroppedCanvas({
                    maxWidth: 1600,
                    maxHeight: 1600,
                    fillColor: '#fff',
                    imageSmoothingEnabled: true,
                    imageSmoothingQuality: 'high',
                });
                if (!canvas) return;
                canvas.toBlob((blob) => {
                    if (!blob) return;
                    // Inject blob ke input file agar tetap di-submit (nama file baru)
                    const file = new File([blob], `${name}-cropped-${Date.now()}.png`, { type: 'image/png' });
                    try {
                        const dt = new DataTransfer();
                        dt.items.add(file);
                        if (input) input.files = dt.files;
                    } catch (_) {
                        // Fallback jika DataTransfer tidak didukung
                        showError('Browser tidak mendukung penyisipan file. Pilih file langsung.');
                    }
                    // Tampilkan hasil crop sebagai preview
                    showPreview(canvas.toDataURL('image/png'));
                    closeModal();
                }, 'image/png');
            });
        }

        // -- State awal: jika ada gambar existing (mode edit), tampilkan preview --
        if (current) showPreview(current);
    });
})();

/* ============================================================
   DELETE MODAL — vanilla JS + data-* (100% CSP-safe, no eval)
   Membaca message dari tombol (data-delete-message) lalu
   menampilkannya via textContent (anti-XSS).
   ============================================================ */
(function initDeleteModal() {
    document.querySelectorAll('[data-delete-open]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.dataset.deleteTarget;
            const message = btn.dataset.deleteMessage || '';
            const modal = targetId ? document.getElementById(targetId) : null;
            if (!modal) return;

            const textEl = modal.querySelector('[data-delete-text]');
            const titleEl = modal.querySelector('[data-delete-title]');
            if (textEl) textEl.textContent = message;   // textContent = anti-XSS
            if (titleEl) titleEl.textContent = titleEl.textContent; // title default, biarkan

            modal.classList.remove('hidden');
            modal.setAttribute('aria-hidden', 'false');
        });

        // Close handlers: semua [data-delete-close] di dalam modal
        const modal = btn.dataset.deleteTarget ? document.getElementById(btn.dataset.deleteTarget) : null;
        if (modal) {
            modal.querySelectorAll('[data-delete-close]').forEach((el) => {
                el.addEventListener('click', () => {
                    modal.classList.add('hidden');
                    modal.setAttribute('aria-hidden', 'true');
                });
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                    modal.classList.add('hidden');
                    modal.setAttribute('aria-hidden', 'true');
                }
            });
        }
    });
})();

/* ============================================================
   LUCIDE — mount after DOM ready (called per-page after render)
   ============================================================ */
function mountIcons() {
    if (window.lucideIcons) {
        window.lucideIcons.createIcons({
            icons: window.lucideIcons.icons,
        });
    }
}
window.mountIcons = mountIcons;
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', mountIcons);
} else {
    mountIcons();
}

/* ============================================================
   EDITORIAL PERSONAL BRAND — Near-Black + Electric Coral
   Public-only interactions. All gated on [data-design="editorial"].
   ============================================================ */
const isEditorial = () => document.documentElement.getAttribute('data-design') === 'editorial';

/* --- Coral cursor dot (desktop only, spring lerp) --- */
(function initCoralCursor() {
    if (!isEditorial()) return;
    const dot = document.querySelector('.coral-cursor-dot');
    if (!dot) return;
    if (window.matchMedia('(pointer: coarse)').matches) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    let targetX = window.innerWidth / 2;
    let targetY = window.innerHeight / 2;
    let curX = targetX;
    let curY = targetY;
    let raf = null;

    document.addEventListener('mousemove', (e) => {
        targetX = e.clientX;
        targetY = e.clientY;
        dot.style.opacity = '1';
        if (!raf) raf = requestAnimationFrame(loop);
    }, { passive: true });

    function loop() {
        curX += (targetX - curX) * 0.18; // lerp
        curY += (targetY - curY) * 0.18;
        dot.style.left = `${curX}px`;
        dot.style.top = `${curY}px`;
        raf = (Math.abs(targetX - curX) > 0.5 || Math.abs(targetY - curY) > 0.5)
            ? requestAnimationFrame(loop)
            : null;
    }

    // Hover on project cards -> enlarge to "View" badge
    document.querySelectorAll('.project-card').forEach((card) => {
        card.addEventListener('mouseenter', () => dot.classList.add('is-large'));
        card.addEventListener('mouseleave', () => dot.classList.remove('is-large'));
    });

    document.addEventListener('mouseleave', () => { dot.style.opacity = '0'; });
})();

/* --- Infinite logo marquee — duplicate content for seamless loop --- */
(function initMarquee() {
    if (!isEditorial()) return;
    const track = document.querySelector('.marquee-track');
    if (!track) return;
    // Duplicate children so translateX(-50%) loops seamlessly
    track.innerHTML += track.innerHTML;
})();

/* --- Editorial scroll reveal (IntersectionObserver) --- */
(function initEditorialReveal() {
    if (!isEditorial()) return;
    const els = document.querySelectorAll('.reveal-editorial');
    if (!els.length) return;
    if (!('IntersectionObserver' in window)) {
        els.forEach((el) => el.classList.add('is-visible'));
        return;
    }
    const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                io.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });
    els.forEach((el) => io.observe(el));
})();

/* --- Editorial navbar — dark blur when scrolled --- */
(function initEditorialNav() {
    if (!isEditorial()) return;
    const nav = document.querySelector('.nav-editorial');
    if (!nav) return;
    const onScroll = () => nav.classList.toggle('is-scrolled', window.scrollY > 24);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
})();

/* --- Editorial mobile menu — vanilla JS (CSP-safe, no eval, no Alpine).
       Overlay is display:none by default; only .is-open shows it.
       Desktop always hidden via CSS media query (min-width:768px). --- */
(function initEditorialMenu() {
    if (!isEditorial()) return;
    const overlay = document.getElementById('mobileMenu');
    const toggleBtn = document.querySelector('[data-menu-toggle]');
    if (!overlay || !toggleBtn) return;

    const openMenu = () => {
        overlay.classList.add('is-open');
        document.body.style.overflow = 'hidden'; // lock scroll
        toggleBtn.setAttribute('aria-expanded', 'true');
    };
    const closeMenu = () => {
        overlay.classList.remove('is-open');
        document.body.style.overflow = '';
        toggleBtn.setAttribute('aria-expanded', 'false');
    };

    toggleBtn.addEventListener('click', () => {
        overlay.classList.contains('is-open') ? closeMenu() : openMenu();
    });

    // Close on any [data-menu-close] (× button, nav links)
    overlay.querySelectorAll('[data-menu-close]').forEach((el) => {
        el.addEventListener('click', closeMenu);
    });

    // Close on Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeMenu();
    });

    // Close when resizing to desktop (>=768px)
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 768) closeMenu();
    });
})();

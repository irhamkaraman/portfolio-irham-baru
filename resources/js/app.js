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
   ============================================================ */
document.addEventListener('alpine:init', () => {
    Alpine.data('imageCropper', (config) => ({
        ratio: config.ratio || '4/3',
        name: config.name || 'image',
        current: config.current || '',
        previewUrl: '',
        cropSrc: '',
        modalOpen: false,
        serverError: '',
        cropper: null,

        init() {
            if (this.current) this.previewUrl = this.current;
        },

        onFileChange(event) {
            const file = event.target.files[0];
            if (!file) return;
            if (!file.type.startsWith('image/')) {
                this.serverError = 'File harus berupa gambar.';
                return;
            }
            const reader = new FileReader();
            reader.onload = (e) => {
                this.previewUrl = e.target.result;
                this.cropSrc = e.target.result;
            };
            reader.readAsDataURL(file);
        },

        ratioNum() {
            const parts = String(this.ratio).split('/').map((p) => parseFloat(p));
            if (parts.length === 2 && parts[0] > 0 && parts[1] > 0) {
                return parts[0] / parts[1];
            }
            return 4 / 3;
        },

        openModal() {
            this.modalOpen = true;
            this.$nextTick(() => {
                if (this.cropper) this.cropper.destroy();
                if (this.$refs.cropImage && this.cropSrc) {
                    this.cropper = new Cropper(this.$refs.cropImage, {
                        aspectRatio: this.ratioNum(),
                        viewMode: 1,
                        autoCropArea: 1.0,
                        responsive: true,
                        checkOrientation: false,
                    });
                }
            });
        },

        closeModal() {
            this.modalOpen = false;
            if (this.cropper) { this.cropper.destroy(); this.cropper = null; }
        },

        rotate(deg) {
            if (this.cropper) this.cropper.rotate(deg);
        },

        applyCrop() {
            if (!this.cropper) return;
            const canvas = this.cropper.getCroppedCanvas({
                maxWidth: 1600,
                maxHeight: 1600,
                fillColor: '#fff',
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high',
            });
            if (!canvas) return;
            canvas.toBlob((blob) => {
                if (!blob) return;
                // Kirim blob ke input file (agar nama file tetap di-submit)
                const file = new File([blob], `${this.name}-cropped-${Date.now()}.png`, { type: 'image/png' });
                const dt = new DataTransfer();
                dt.items.add(file);
                this.$refs.fileInput.files = dt.files;
                this.previewUrl = canvas.toDataURL('image/png');
                this.closeModal();
            }, 'image/png');
        },

        reset() {
            this.previewUrl = '';
            this.cropSrc = '';
            this.serverError = '';
            if (this.$refs.fileInput) this.$refs.fileInput.value = '';
            if (this.cropper) { this.cropper.destroy(); this.cropper = null; }
        },
    }));
});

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

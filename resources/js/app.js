import './bootstrap';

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

// -- Helper: kompresi canvas ke JPEG bertingkat sampai di bawah batas ukuran --
// Mengembalikan Promise<Blob|null>. Mencoba kualitas dari list secara
// berurutan; bila masih > MAX_BYTES di kualitas terendah, kembalikan
// blob terakhir yang dihasilkan (tetap < 950KB dalam praktik normal).
function canvasToBlobCompressed(canvas, maxBytes, qualitySteps) {
    const steps = qualitySteps && qualitySteps.length ? qualitySteps : [0.82, 0.72, 0.60, 0.50, 0.40];
    return new Promise((resolve) => {
        let idx = 0;
        let lastBlob = null;
        const attempt = () => {
            const q = steps[idx];
            canvas.toBlob((blob) => {
                if (!blob) { resolve(lastBlob); return; }
                lastBlob = blob;
                if (blob.size <= maxBytes || idx >= steps.length - 1) {
                    resolve(blob);
                } else {
                    idx += 1;
                    attempt();
                }
            }, 'image/jpeg', q);
        };
        attempt();
    });
}

// -- Helper: Blob -> dataURL (untuk preview) --
function blobToDataURL(blob) {
    return new Promise((resolve, reject) => {
        const fr = new FileReader();
        fr.onload = () => resolve(fr.result);
        fr.onerror = () => reject(fr.error);
        fr.readAsDataURL(blob);
    });
}

// -- Helper: format byte ke teks ramah (mis. "245 KB") --
function formatBytes(bytes) {
    if (!bytes || bytes <= 0) return '0 B';
    if (bytes < 1024) return `${bytes} B`;
    const kb = bytes / 1024;
    if (kb < 1024) return `${kb < 10 ? kb.toFixed(1) : Math.round(kb)} KB`;
    return `${(kb / 1024).toFixed(1)} MB`;
}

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

        // -- Terapkan (apply crop) dengan kompresi otomatis < 1 MB --
        const applyBtn = root.querySelector('[data-cropper-apply]');
        if (applyBtn) {
            applyBtn.addEventListener('click', async () => {
                if (!cropper) return;

                // (1) Hitung dimensi target: dibulatkan ke kelipatan pembilang rasio
                //     supaya RASIO PERSIS lolos rule `dimensions:ratio` Laravel
                //     (toleransi = 1/(max+1) ≈ 0.0006 — pembulatan ke kelipatan
                //     numerator menjamin deviasi 0). maxWidth diambil dari dataset.
                const maxW = parseInt(root.dataset.cropperMaxWidth || '1600', 10) || 1600;
                const ratioStr = String(ratio);
                const rParts = ratioStr.split('/').map((p) => parseFloat(p));
                const num = rParts[0] > 0 ? rParts[0] : 4;
                const den = rParts[1] > 0 ? rParts[1] : 3;
                // width terbesar <= maxW yang habis dibagi num
                let outW = Math.floor(maxW / num) * num;
                if (outW < 16) outW = num * 16; // jangan terlalu kecil
                const outH = Math.round((outW * den) / num);

                const canvas = cropper.getCroppedCanvas({
                    width: outW,
                    height: outH,
                    fillColor: '#fff',
                    imageSmoothingEnabled: true,
                    imageSmoothingQuality: 'high',
                });
                if (!canvas) return;

                // (2) Kompresi bertingkat: mulai kualitas 0.82, turun otomatis
                //     0.72 → 0.60 → 0.50 → 0.40 sampai blob < 950 KB (aman di
                //     bawah batas 1024/1048/2048 KB backend). Format WAJIB
                //     jpeg — backend hanya menerima jpeg/png/jpg (bukan webp).
                const MAX_BYTES = 950 * 1024;
                const QUALITY_STEPS = [0.82, 0.72, 0.60, 0.50, 0.40];
                const blob = await canvasToBlobCompressed(canvas, MAX_BYTES, QUALITY_STEPS);
                if (!blob) {
                    showError('Gagal mengompresi gambar. Coba gambar lain.');
                    return;
                }

                // (3) File hasil: ekstensi .jpg agar cocok dengan mimes:jpeg backend
                const file = new File([blob], `${name}-cropped-${Date.now()}.jpg`, { type: 'image/jpeg' });
                try {
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    if (input) input.files = dt.files;
                } catch (_) {
                    showError('Browser tidak mendukung penyisipan file. Pilih file langsung.');
                }

                // (4) Preview hasil & tampilkan ukuran file (info ke admin)
                const dataUrl = await blobToDataURL(blob);
                showPreview(dataUrl);
                const sizeEl = root.querySelector('[data-cropper-size]');
                if (sizeEl) {
                    sizeEl.textContent = `Ukuran hasil: ${formatBytes(blob.size)} (${outW}×${outH}px, otomatis dikompresi)`;
                    sizeEl.classList.remove('hidden');
                }
                closeModal();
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

/* --- Coral cursor dot (desktop only, multi-state, spring lerp) ---
   States driven by data-cursor on hovered element:
     data-cursor="blend"  -> .is-blend (72px white, mix-blend difference)
     data-cursor="view"   -> .is-view  (68px coral "View" pill)
     data-cursor="small"  -> .is-small (24px coral outline)
   Delegated mouseover/mouseout so it works on every public page
   without per-element wiring. 100% CSP-safe (no eval). */
(function initCoralCursor() {
    if (!isEditorial()) return;
    const dot = document.querySelector('.coral-cursor-dot');
    if (!dot) return;
    if (window.matchMedia('(pointer: coarse)').matches) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    // Reveal the dot (CSS hides it pre-JS via display:none) and start hidden
    // (opacity 0) until the first real mousemove. Use a class (not inline
    // display) so the stylesheet's display:flex for .is-view wins and the
    // "View" label stays centered — an inline display:block overrode it.
    dot.classList.add('is-active');
    dot.style.opacity = '0';

    let targetX = window.innerWidth / 2;
    let targetY = window.innerHeight / 2;
    let curX = targetX;
    let curY = targetY;
    let raf = null;
    let lastT = null;
    let currentState = null;

    const STATE_CLASS = { blend: 'is-blend', view: 'is-view', small: 'is-small' };

    function setState(state) {
        if (state === currentState) return;
        if (currentState) dot.classList.remove(STATE_CLASS[currentState]);
        if (state && STATE_CLASS[state]) dot.classList.add(STATE_CLASS[state]);
        currentState = state;
    }

    document.addEventListener('mousemove', (e) => {
        targetX = e.clientX;
        targetY = e.clientY;
        dot.style.opacity = '1';
        if (!raf) raf = requestAnimationFrame(loop);
    }, { passive: true });

    // Delegated state: find nearest [data-cursor] from the target
    document.addEventListener('mouseover', (e) => {
        const el = e.target.closest && e.target.closest('[data-cursor]');
        setState(el ? el.dataset.cursor : null);
    });
    document.addEventListener('mouseout', (e) => {
        const el = e.target.closest && e.target.closest('[data-cursor]');
        if (el && !el.contains(e.relatedTarget)) setState(null);
    });

    function loop(now) {
        // Frame-rate-independent exponential smoothing (lerp): the old fixed
        // 0.18 lerp trailed up to ~360px behind during fast flicks. This
        // converges at the same rate regardless of display refresh, so the
        // pill tracks the cursor closely but still eases in/out smoothly.
        if (lastT === null) lastT = now;
        const dt = Math.min(0.05, (now - lastT) / 1000); // clamp to 50ms
        lastT = now;
        const a = 1 - Math.pow(1 - 0.35, dt * 60);
        curX += (targetX - curX) * a;
        curY += (targetY - curY) * a;
        dot.style.left = `${curX}px`;
        dot.style.top = `${curY}px`;
        raf = (Math.abs(targetX - curX) > 0.5 || Math.abs(targetY - curY) > 0.5)
            ? requestAnimationFrame(loop)
            : (lastT = null, null);
    }

    document.addEventListener('mouseleave', () => { dot.style.opacity = '0'; });
})();

/* --- Magnetic effect — subtle pull toward cursor (max ~10px X/Y).
   Vanilla JS + rAF lerp. Only on [data-magnetic]. CSP-safe. --- */
(function initMagnetic() {
    if (!isEditorial()) return;
    if (window.matchMedia('(pointer: coarse)').matches) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    document.querySelectorAll('[data-magnetic]').forEach((el) => {
        let raf = null;
        let targetDX = 0;
        let targetDY = 0;
        let curDX = 0;
        let curDY = 0;

        el.addEventListener('mousemove', (e) => {
            const r = el.getBoundingClientRect();
            // Offset from center, clamped to ±10px
            const dx = (e.clientX - (r.left + r.width / 2)) / (r.width / 2);
            const dy = (e.clientY - (r.top + r.height / 2)) / (r.height / 2);
            targetDX = Math.max(-10, Math.min(10, dx * 10));
            targetDY = Math.max(-10, Math.min(10, dy * 10));
            if (!raf) raf = requestAnimationFrame(step);
        });

        el.addEventListener('mouseleave', () => {
            targetDX = 0;
            targetDY = 0;
            if (!raf) raf = requestAnimationFrame(step);
        });

        function step() {
            curDX += (targetDX - curDX) * 0.2;
            curDY += (targetDY - curDY) * 0.2;
            el.style.transform = `translate3d(${curDX.toFixed(2)}px, ${curDY.toFixed(2)}px, 0)`;
            raf = (Math.abs(targetDX - curDX) > 0.1 || Math.abs(targetDY - curDY) > 0.1)
                ? requestAnimationFrame(step)
                : null;
        }
    });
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

/* ============================================================
   CSP-SAFE INLINE REPLACEMENTS
   Handler inline (onclick/oninput/onerror) & <script> inline di
   halaman aktif dipindah ke sini supaya script-src CSP TANPA
   'unsafe-inline'. Semua di-delegate via data-* attribute.
   ============================================================ */

// Theme toggle button ([data-theme-toggle]) — menggantikan onclick="toggleTheme()"
document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-theme-toggle]');
    if (btn && window.toggleTheme) window.toggleTheme();
});

// Hero portrait fallback — menggantikan onerror="this.src='...jpeg'"
document.addEventListener('error', (e) => {
    const img = e.target.closest('[data-hero-fallback]');
    if (!img || img.dataset.fallbackApplied) return;
    img.dataset.fallbackApplied = '1';
    const fallback = img.getAttribute('data-hero-fallback');
    if (fallback) img.src = fallback;
}, true); // capture: error events don't bubble

// Skill range label — menggantikan oninput="nextElementSibling.innerText = value + '%'"
document.addEventListener('input', (e) => {
    const input = e.target.closest('[data-range-label]');
    if (!input) return;
    const label = input.nextElementSibling;
    if (label) label.innerText = input.value + '%';
});

/* ============================================================
   AUTO-SLUG — generate kebab-case lowercase dari judul (CSP-safe).
   Berjalan hanya saat field slug hadir ([data-slug-field]).
   - Tidak menimpa slug bila admin sudah mengetik manual.
   - Hanya mengisi otomatis saat field slug masih kosong.
   ============================================================ */
(function initAutoSlug() {
    document.querySelectorAll('[data-slug-field]').forEach((wrap) => {
        const slugInput = wrap.querySelector('[data-slug-target]');
        const sourceSel = wrap.dataset.slugSource;
        if (!slugInput || !sourceSel) return;
        const sourceInput = document.querySelector(sourceSel);
        if (!sourceInput) return;

        function toSlug(str) {
            return String(str)
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '') // buang karakter selain huruf/angka/spasi/dash
                .replace(/[\s_]+/g, '-')     // spasi & underscore -> dash
                .replace(/-+/g, '-')         // dash ganda -> satu
                .replace(/^-+|-+$/g, '');    // buang dash ujung
        }

        // Isi otomatis hanya saat slug masih kosong / masih hasil auto-generate.
        // Tandai via data-slug-auto = '1' saat diisi otomatis.
        sourceInput.addEventListener('input', () => {
            if (slugInput.dataset.slugAuto !== '1' && slugInput.value.trim() !== '') return;
            const slug = toSlug(sourceInput.value);
            slugInput.value = slug;
            slugInput.dataset.slugAuto = slug ? '1' : '';
        });

        // Bila admin mengetik manual, berhenti auto-generate.
        slugInput.addEventListener('input', () => {
            slugInput.dataset.slugAuto = '';
        });
    });
})();

// Admin sidebar (mobile) — menggantikan Alpine x-data/@click (CSP-safe, no eval).
// Toggle membuka/menutup sidebar; tombol close & klik di luar menutupnya.
(function initAdminSidebar() {
    const sidebar = document.querySelector('[data-sidebar]');
    const toggleBtn = document.querySelector('[data-sidebar-toggle]');
    if (!sidebar || !toggleBtn) return;

    const isOpen = () => sidebar.classList.contains('flex');
    const setOpen = (open) => {
        sidebar.classList.toggle('flex', open);
        sidebar.classList.toggle('hidden', !open);
        toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    };

    toggleBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        setOpen(!isOpen());
    });

    sidebar.querySelectorAll('[data-sidebar-close]').forEach((btn) => {
        btn.addEventListener('click', (e) => { e.stopPropagation(); setOpen(false); });
    });

    // Klik di luar sidebar (area main) menutup di layar mobile
    document.addEventListener('click', (e) => {
        if (!window.matchMedia('(min-width: 1024px)').matches) {
            if (isOpen() && !sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
                setOpen(false);
            }
        }
    });
})();

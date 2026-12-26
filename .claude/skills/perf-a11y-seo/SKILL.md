---
name: perf-a11y-seo
description: Optimasi performa (Core Web Vitals), aksesibilitas (kontras, keyboard nav), dan SEO (meta tags, OpenGraph) untuk portfolio.
---

# Performa, Aksesibilitas & SEO

## 1. Optimasi Gambar (Core Web Vitals)
- [ ] `<img>` punya `width`/`height` (hindari CLS).
- [ ] `loading="lazy"` untuk gambar di bawah fold.
- [ ] `decoding="async"` untuk gambar non-kritis.
- [ ] Format modern (WebP/AVIF) untuk gambar besar — `asset()` dengan versi.
- [ ] Alt text deskriptif & relevan (bukan cuma nama file).

## 2. Performa Umum
- [ ] Aset statis di-cache (Cache-Control untuk /public).
- [ ] Hindari render-blocking CSS/JS yang tidak perlu.
- [ ] Gunakan Vite build (`npm run build`) untuk produksi.
- [ ] `composer install --optimize-autoloader --no-dev` di server produksi.

## 3. Aksesibilitas (WCAG 2.1 AA)
- [ ] Kontras teks ≥ 4.5:1 (teks normal), ≥ 3:1 (teks besar).
- [ ] Navigasi keyboard: semua elemen interaktif dapat difokus & dioperasikan.
- [ ] `:focus-visible` outline jelas (minimal 2px, warna kontras).
- [ ] `prefers-reduced-motion` dihormati (nonaktifkan animasi).
- [ ] Form punya `<label>` terkait (bukan cuma placeholder).
- [ ] `<html lang="id">` (set di layouts/home.blade.php — verifikasi).
- [ ] Heading berurutan (h1 → h2 → h3), tidak melompat.

## 4. SEO
- [ ] Meta description unik per halaman (sudah ada di home — verifikasi panjang 150–160 char).
- [ ] OpenGraph tags lengkap (og:title, og:type, og:url, og:image, og:description) — sudah ada.
- [ ] Canonical URL per halaman.
- [ ] `robots.txt` & `sitemap.xml` (buat sitemap dinamis untuk route publik).
- [ ] JSON-LD (Person/WebSite) untuk rich results.
- [ ] `hreflang` untuk variasi bahasa (id/en) — sudah di home.

## Checklist
- [ ] Audit Lighthouse: Performance ≥ 90, Accessibility ≥ 95, SEO ≥ 95, Best Practices ≥ 95.
- [ ] Core Web Vitals: LCP < 2.5s, CLS < 0.1, INP < 200ms.
- [ ] Verifikasi via Playwright di breakpoint 360/768/1024.

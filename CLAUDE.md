# CLAUDE.md — Portfolio Irham

## Ringkasan Proyek
Aplikasi **portfolio pribadi** berbasis Laravel — area publik (home) & admin (auth session).
Dibangun oleh Lazuardi Irham Karaman; di-host di `irhamkaraman.my.id`.

## Tech Stack
- **Backend:** PHP 8.3, Laravel 10 (target upgrade L11/L12), Eloquent ORM, MySQL (`DB_DATABASE=portfolio-irham`)
- **Frontend:** Blade, custom CSS (`public/assets/css/style.css`), Bootstrap (admin, `dist`), IonIcons + FontAwesome, Google Fonts (Public Sans)
- **Build:** Vite 5 + laravel-vite-plugin (skeleton)
- **Package mgr:** Composer 2.8 + npm 10
- **Model:** 9 (User, Portfolio, Category, Blog, Contact, Education, Experiences, Skill, Service, Technology)

## Perintah
```bash
npm run dev            # Vite dev server
npm run build          # build aset produksi
php artisan serve      # jalankan app lokal (http://localhost:8000)
composer audit         # audit keamanan dependency (WAJIB sebelum commit)
php artisan test       # jalankan test suite
php artisan migrate    # jalankan migrasi DB
```

## Konvensi Kode
- **View:** Blade, snake_case; komponen di `resources/views/component/`; layouts di `layouts/`.
- **Controller:** single-responsibility; validasi di controller (belum ada FormRequest — boleh di-refactor nanti).
- **Route:** grup `Route::prefix()`; route publik TANPA `auth`; admin di grup `middleware auth`.
- **Output:** **SELALU escape `{{ }}`**. JANGAN `{!! !!}` untuk input user tanpa `strip_tags` allowlist.

## Design System (target — Modern Minimalist, palet Oranye + Amber)
- **Warna & spacing:** token CSS variables di `public/assets/css/style.css`; TANPA hex hardcoded di view.
- **Font:** Public Sans (Google Fonts). **Icon:** IonIcons + FontAwesome.
- **Responsif:** mobile-first; breakpoint 360px / 768px / 1024px. Verifikasi via Playwright.
- **Komponen:** konsisten antar halaman home & admin (satu design language).

## Guardrail WAJIB (setiap perubahan)
1. **JANGAN commit** `.env`, `portfolio_db_backup.sql`, `*.sql`, atau file berisi secret. Pastikan `.gitignore` memuatnya.
2. `APP_DEBUG` HARUS `false` di produksi; jangan pernah `true` untuk deploy.
3. Semua input user → validasi ketat + escape output (anti XSS).
4. Setiap endpoint tulis (POST/PUT/DELETE) WAJIB `@csrf`; endpoint publik WAJIB `throttle`.
5. Upload: nama file pakai `timestamp.ext` (bukan `getClientOriginalName`), validasi `image|mimes|max` + `dimensions`.
6. Sebelum push: `composer audit` bersih (0 critical/high) + test lulus.
7. Security headers di `public/.htaccess` (CSP, X-Frame-Options, X-Content-Type-Options, Referrer-Policy, Permissions-Policy).
8. Jangan hapus file tanpa konfirmasi pengguna (welcome.blade.php & image.png sedang dalam review).

## Keamanan (Fase 4 Final Hardening — selesai 2026-12-27)
- **SecurityHeaders middleware** (`app/Http/Middleware/SecurityHeaders.php`, terdaftar global di `Kernel::$middleware`): mengirim `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy: camera=(), microphone=(), geolocation=()`, `Strict-Transport-Security` (hanya HTTPS/production), dan **CSP strict** (`script-src 'self'` TANPA `'unsafe-eval'`/`'unsafe-inline'`).
- **CSP aktif:** `default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com data:; img-src 'self' data: blob: https:; frame-src https://www.google.com https://maps.google.com https://www.openstreetmap.org; connect-src 'self'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'self'; upgrade-insecure-requests`.
  - `style-src 'unsafe-inline'` DIPERTAHANKAN (inline style untuk skill bar/aspect-ratio aman, bukan XSS).
  - `img-src blob:` DIBUTUHKAN untuk preview Cropper.js.
- **Semua inline `<script>`/event handler direfactor ke `resources/js/app.js` via data-* delegation** (toggleTheme, hero-fallback, range-label, remount lucide) supaya `script-src` bisa `'self'`.
- **Catatan penting:** Alpine.js (admin) memakai `new AsyncFunction` → 4 console error CSP `unsafe-eval` NON-FATAL di halaman admin. Keputusan: **pertahankan CSP strict** (keamanan > kebersihan console). Jangan tambahkan `'unsafe-eval'` kecuali benar-benar perlu.
- **NoIndexAdminHeaders** (alias `noindex.admin`): `X-Robots-Tag: noindex, nofollow, noarchive, nosnippet` pada `/auth` & grup admin. Jangan dihapus.
- **`.htaccess` disinkronkan** dengan CSP middleware (untuk Apache). **Di Nginx/OpenResty (1Panel) gunakan snippet dari `docs/nginx-security.conf`** — `.htaccess` DIABAIKAN oleh Nginx, middleware PHP yang menangani.
- **Dependency (2026-12-27):** `npm audit --omit=dev` = **0 vuln** (produksi bersih). `composer audit` = 43 advisory semua `medium`/`low` + 5 `high` (framework ×3, serializable-closure, phpunit). **TIDAK BISA dipatch di Laravel 10** — semua fix di L12.x; upgrade L11/L12 = pekerjaan lanjutan. Mitigasi serializable-closure: pastikan `APP_KEY` terisi & tidak bocor.
- **Konvensi keamanan tambahan:** JANGAN pakai rule `email` di validasi tanpa kebutuhan (CVE-2026-48019 CRLF); sanitasi nama via `NameCleaner::clean()`, konten via `HtmlSanitizer::clean()`.

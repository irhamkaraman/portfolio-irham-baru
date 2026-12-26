# CLAUDE.md — Portfolio Irham

## Ringkasan Proyek
Aplikasi **portfolio pribadi** berbasis Laravel — area publik (home) & admin (auth session).
Dibangun oleh Lazuardi Irham Karaman; di-host di `irhamkaraman.my.id`.

## Tech Stack
- **Backend:** PHP 8.3, Laravel 10 (target upgrade L11/L12), Eloquent ORM, MySQL (`DB_DATABASE=portfolio-irham`)
- **Frontend:** Blade, custom CSS (`public/assets/css/style.css`), Bootstrap (admin, `dist`), IonIcons + FontAwesome, Google Fonts (Public Sans)
- **Build:** Vite 5 + laravel-vite-plugin (skeleton)
- **Package mgr:** Composer 2.8 + npm 10
- **Model:** 10 (User, Portfolio, Category, Blog, Contact, Education, Experiences, Skill, Service, Team, Technology)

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

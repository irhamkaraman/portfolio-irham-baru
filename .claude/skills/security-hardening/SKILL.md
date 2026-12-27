---
name: security-hardening
description: Checklist OWASP dasar untuk web/portfolio — sanitasi input/XSS, keamanan form kontak, CSP & security headers, dependency audit, proteksi secret.
---

# Security Hardening

Checklist keamanan yang WAJIB dipatuhi untuk project portfolio Laravel ini.

## 1. Sanitasi Input & XSS
- [ ] Semua output user di-escape `{{ }}` (Blade auto-escape).
- [ ] Jika perlu HTML rich-text, gunakan `strip_tags($val, $allowlist)` atau HTMLPurifier — JANGAN `{!! !!}` polos.
- [ ] Validasi server-side untuk SEMUA field input (bukan cuma required).

## 2. Form Kontak & Endpoint Publik
- [ ] `@csrf` di semua form POST.
- [ ] Rate limit (`throttle:10,1`) di `contact.store`.
- [ ] Rate limit (`throttle:5,1`) di login (anti brute-force).
- [ ] Validasi email format (`email` rule), panjang pesan dibatasi (`max`).

## 3. Security Headers (Fase 4 — middleware PHP, sync .htaccess)
- [x] **SecurityHeaders middleware** (`app/Http/Middleware/SecurityHeaders.php`, global di `Kernel`) — sumber utama.
- [x] `Content-Security-Policy` strict: `script-src 'self'` TANPA `'unsafe-eval'`/`'unsafe-inline'`.
- [x] `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`.
- [x] `Referrer-Policy: strict-origin-when-cross-origin`.
- [x] `Permissions-Policy: camera=(), microphone=(), geolocation=()`.
- [x] `Strict-Transport-Security` (hanya HTTPS / production).
- [x] `public/.htaccess` DISINKRONKAN dengan middleware (Apache). Di Nginx/OpenResty 1Panel gunakan **`docs/nginx-security.conf`** (`.htaccess` diabaikan Nginx).
- [x] `NoIndexAdminHeaders` (`X-Robots-Tag: noindex, nofollow, noarchive, nosnippet`) pada `/auth` & admin.

**Caveat CSP & Alpine:** Alpine.js (admin) memakai `new AsyncFunction` → 4 console error `unsafe-eval` NON-FATAL. Keputusan final: **PERTAHANKAN CSP strict** (jangan tambah `'unsafe-eval'`). Semua inline script/handler sudah direfactor ke `resources/js/app.js` via data-* agar `script-src 'self'` berjalan.

## 4. Dependency Audit (status 2026-12-27)
- [x] `npm audit --omit=dev` = **0 vulnerabilities** (produksi bersih).
- [x] `composer audit` = 43 advisory, semua `medium`/`low` + 5 `high` (framework ×3, serializable-closure, phpunit).
- [ ] **TIDAK BISA dipatch di Laravel 10** — semua fix di L12.x. Upgrade L11/L12 = pekerjaan lanjutan (TIDAK dilakukan di Fase 4).
- [ ] `laravel/framework` 10.50.5 → fix di 12.x; `nesbot/carbon` 2.73.0 → fix di 3.17 (framework kunci ^2.67); `serializable-closure` 1.3.7 → fix di 2.0.16 (framework kunci ^1.3).
- [ ] Mitigasi serializable-closure (insecure deserialization saat APP_KEY bocor): **pastikan `APP_KEY` terisi & tidak bocor** di server.
- [x] `esbuild`/`vite` vuln (npm dev-only, fix butuh vite@8 breaking) — **dev-only, tidak masuk produksi**.

## 5. Proteksi Secret
- [ ] `.env` TIDAK di-commit (ada di .gitignore).
- [ ] `*.sql` / backup DB di .gitignore.
- [ ] `APP_DEBUG=false` di produksi.
- [ ] Tidak ada API key/credential hardcoded di source.

## 6. Upload File
- [ ] Validasi `image|mimes:png,jpg,jpeg|max` + `dimensions`.
- [ ] Nama file: `timestamp.ext` (bukan `getClientOriginalName`).
- [ ] File disimpan di `storage/app/public` (bukan public root).

## 7. Auth & Session
- [ ] Session cookie `http_only=true`, `same_site=lax`.
- [ ] `secure` cookie aktif saat HTTPS.
- [ ] Rate limit login aktif.
- [ ] Logout invalidasi session (sudah via `auth()->logout()`).

## Referensi
- OWASP Top 10 (2025), OWASP Cheat Sheet (Input Validation, XSS, File Upload, Session).
- Laravel security docs.

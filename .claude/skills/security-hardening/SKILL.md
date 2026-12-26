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

## 3. Security Headers (public/.htaccess)
- [ ] `Content-Security-Policy` (frame-ancestors + direktif utama).
- [ ] `X-Frame-Options: SAMEORIGIN`.
- [ ] `X-Content-Type-Options: nosniff`.
- [ ] `Referrer-Policy: strict-origin-when-cross-origin`.
- [ ] `Permissions-Policy` (geolocation/microphone/camera/payment=()).
- [ ] `Strict-Transport-Security` (HSTS, saat HTTPS).

## 4. Dependency Audit
- [ ] `composer audit` bersih (0 critical/high) sebelum push.
- [ ] Laravel di-upgrade dari 10 (EOL) ke 11/12.
- [ ] `guzzlehttp/guzzle`, `symfony/*` di-update ke versi bebas CVE.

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

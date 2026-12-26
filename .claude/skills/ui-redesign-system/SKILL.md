---
name: ui-redesign-system
description: Aturan design system untuk perombakan UI/UX — tipografi, palet warna, spacing, layout responsif, animasi halus, dan konsistensi komponen.
---

# UI Redesign System

Skill ini mendefinisikan aturan desain untuk perombakan tampilan portfolio (Modern Minimalist, palet Oranye + Amber).

## Prinsip
1. **Token-based:** Semua warna/spacing/font pakai CSS variables, bukan hex hardcoded di view.
2. **Konsisten:** Satu design language untuk home & admin.
3. **Mobile-first:** Desain dari 360px ke atas; breakpoint 768px & 1024px.
4. **Aksesibel:** Kontras minimal WCAG AA (4.5:1), fokus keyboard terlihat.
5. **Animasi halus:** Durasi 150–300ms, easing `cubic-bezier(0.4,0,0.2,1)`, hormati `prefers-reduced-motion`.

## Palet (Oranye + Amber)
| Token | Nilai | Kegunaan |
|---|---|---|
| `--color-primary` | `#f97316` (orange-500) | aksen, tombol utama |
| `--color-primary-dark` | `#ea580c` (orange-600) | hover |
| `--color-accent` | `#f59e0b` (amber-500) | highlight, badge |
| `--color-bg` | `#ffffff` | background utama |
| `--color-bg-soft` | `#f8f9fa` | section alt |
| `--color-text` | `#1f2937` | teks utama |
| `--color-text-muted` | `#6b7280` | teks sekunder |
| `--color-border` | `#e5e7eb` | border halus |
| `--radius` | `12px` | sudut membulat |
| `--shadow-sm` / `--shadow-md` | lembut | kartu elevasi |

## Tipografi
- **Font:** Public Sans (Google Fonts).
- **H1:** 2rem (mobile) → 2.75rem (desktop), weight 700.
- **H2:** 1.5rem → 2rem, weight 600.
- **Body:** 1rem, line-height 1.6, weight 400.
- **Caption:** 0.875rem, muted.

## Spacing (skala 4px)
`4, 8, 12, 16, 24, 32, 48, 64px` — gunakan konsisten (margin/padding/gap).

## Checklist Implementasi
- [ ] Tidak ada `style="..."` inline untuk warna/spacing (pindah ke class/token).
- [ ] Tidak ada hex hex langsung di Blade (kecuali di file CSS token).
- [ ] Semua `<img>` punya `alt` deskriptif.
- [ ] Fokus state jelas (`:focus-visible` outline) untuk semua elemen interaktif.
- [ ] `prefers-reduced-motion` dihormati.
- [ ] Kontras teks vs background ≥ 4.5:1.

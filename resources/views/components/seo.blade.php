{{-- SEO / GEO head — reusable across all public pages. --}}
{{-- Usage: @include('components.seo', ['title'=>..,'description'=>..,'canonical'=>..,'image'=>..,'type'=>..,'jsonld'=>..]) --}}

<title>{{ $title ?? 'Portfolio — Lazuardi Irham Karaman' }}</title>
<meta name="description" content="{{ $description ?? 'Lazuardi Irham Karaman — web developer. Lihat proyek, resume, dan blog.' }}">
<meta name="author" content="Lazuardi Irham Karaman">
<meta name="robots" content="index, follow">
<meta name="color-scheme" content="light dark">

{{-- Canonical --}}
<link rel="canonical" href="{{ $canonical ?? url()->current() }}">

{{-- Open Graph --}}
<meta property="og:title" content="{{ $title ?? 'Portfolio — Lazuardi Irham Karaman' }}">
<meta property="og:description" content="{{ $description ?? 'Lazuardi Irham Karaman — web developer.' }}">
<meta property="og:type" content="{{ $type ?? 'website' }}">
<meta property="og:url" content="{{ $canonical ?? url()->current() }}">
<meta property="og:image" content="{{ $image ?? asset('storage/avatar/' . ($user->avatar ?? '')) }}">
<meta property="og:site_name" content="Lazuardi Irham Karaman">
<meta property="og:locale" content="id_ID">

{{-- Twitter Card --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title ?? 'Portfolio — Lazuardi Irham Karaman' }}">
<meta name="twitter:description" content="{{ $description ?? 'Lazuardi Irham Karaman — web developer.' }}">
<meta name="twitter:image" content="{{ $image ?? asset('storage/avatar/' . ($user->avatar ?? '')) }}">

{{-- JSON-LD structured data (per-page context) --}}
@if(!empty($jsonld))
<script type="application/ld+json">{!! json_encode($jsonld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endif

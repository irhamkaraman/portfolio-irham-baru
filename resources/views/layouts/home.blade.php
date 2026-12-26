<!DOCTYPE html>
<html lang="id" data-theme="light">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="color-scheme" content="light dark" />
    <title>Portfolio - Lazuardi Irham Karaman</title>

<!-- Meta SEO -->
<meta name="description" content="Lazuardi Irham Karaman adalah seorang web developer berpengalaman dalam pengembangan web, pemrograman, dan analisis sistem. Kunjungi portfolio saya untuk melihat hasil kerja dan proyek-proyek terbaik di bidang teknologi informasi dan pengembangan aplikasi web.">
<meta name="keywords" content="Lazuardi Irham Karaman, portfolio, web developer, Laravel, JavaScript, pengembangan web, developer, IT, front-end, back-end, fullstack, programmer, sistem analisis">
<meta name="author" content="Lazuardi Irham Karaman">
<meta name="robots" content="index, follow">
<meta name="revisit-after" content="1 day">
<meta name="language" content="id">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Canonical URL -->
<link rel="canonical" href="https://irhamkaraman.my.id" />

<!-- Open Graph Protocol -->
<meta property="og:title" content="Portfolio - Lazuardi Irham Karaman" />
<meta property="og:type" content="website" />
<meta property="og:url" content="https://irhamkaraman.my.id" />
<meta property="og:image" content="{{ asset('storage/avatar/' . $user->avatar) }}" />
<meta property="og:description" content="Salam kenal, saya Lazuardi Irham Karaman, seorang web developer dengan keahlian dalam pemrograman dan sistem analisis. Lihat karya-karya saya di bidang IT dan web development." />
<meta property="og:site_name" content="Portfolio - Lazuardi Irham Karaman" />

<!-- LinkedIn -->
<meta property="linkedin:title" content="Portfolio - Lazuardi Irham Karaman" />
<meta property="linkedin:description" content="Kunjungi portfolio saya untuk mengetahui lebih banyak tentang pengalaman saya di bidang web development dan IT." />
<meta property="linkedin:image" content="{{ asset('storage/avatar/' . $user->avatar) }}" />
<meta property="linkedin:url" content="https://id.linkedin.com/in/lazuardi-irham-karaman-3178a3305" />

<!-- Facebook -->
<meta property="facebook:title" content="Portfolio - Lazuardi Irham Karaman" />
<meta property="facebook:description" content="Lihat karya dan pengalaman saya di bidang web development dan pemrograman." />
<meta property="facebook:image" content="{{ asset('storage/avatar/' . $user->avatar) }}" />
<meta property="facebook:url" content="https://web.facebook.com/profile.php?id=100014477028282" />

<!-- Instagram -->
<meta property="instagram:title" content="Portfolio - Lazuardi Irham Karaman" />
<meta property="instagram:description" content="Lihat pengalaman saya di bidang pengembangan web dan IT." />
<meta property="instagram:image" content="{{ asset('storage/avatar/' . $user->avatar) }}" />
<meta property="instagram:url" content="https://www.instagram.com/irhamkaraman/" />


    <!-- execute a link building strategy  -->
    <link rel="canonical" href="https://irhamkaraman.my.id" />
    <link rel="alternate" hreflang="id" href="https://irhamkaraman.my.id" />
    <link rel="alternate" hreflang="en" href="https://irhamkaraman.com" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simple-icons@v3/simple-icons.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQVrfu0qIln9W6eKSsxCxCni3MJC7ghkvxXks6EbSjdppnVCRJSvi4+XlleNKjW8UzPrvwADwQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="shortcut icon" href="{{  asset('storage/favicon/'. $user->favicon) }}" type="image/x-icon" />

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />

    <!-- Design System (Modern Minimalist: Orange + Amber) -->
    <link rel="stylesheet" href="{{ asset('assets/css/tokens.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/design-system.css') }}" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet" />

    <!-- Dark/Light mode toggle -->
    <script>
        (function() {
            const stored = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.setAttribute('data-theme', stored || (prefersDark ? 'dark' : 'light'));
        })();
    </script>
</head>

<body>

    <!-- Dark/Light toggle -->
    <button id="theme-toggle" class="theme-toggle" type="button" aria-label="Ganti tema terang/gelap" title="Ganti tema">
        <ion-icon name="moon-outline" class="icon-light"></ion-icon>
        <ion-icon name="sunny-outline" class="icon-dark"></ion-icon>
    </button>

    @yield('content')

    <script src="{{ asset('assets/js/script.js') }}"></script>
    <script>
        (function() {
            const root = document.documentElement;
            const toggle = document.getElementById('theme-toggle');
            if (!toggle) return;
            const applyIcon = () => {
                const isDark = root.getAttribute('data-theme') === 'dark';
                toggle.querySelector('.icon-light').style.display = isDark ? 'none' : 'block';
                toggle.querySelector('.icon-dark').style.display = isDark ? 'block' : 'none';
            };
            applyIcon();
            toggle.addEventListener('click', () => {
                const isDark = root.getAttribute('data-theme') === 'dark';
                root.setAttribute('data-theme', isDark ? 'light' : 'dark');
                localStorage.setItem('theme', isDark ? 'light' : 'dark');
                applyIcon();
            });
        })();
    </script>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

    <link href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-dark@4/dark.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>

    @session('success')
    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: "top-end",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
            }
        });
        Toast.fire({
            icon: "success",
            title: "{{ session('success') }}"
        });
    </script>
    @endsession

    @session('error')
    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: "top-end",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
            }
        });
        Toast.fire({
            icon: "error",
            title: "{{ session('error') }}"
        });
    </script>
    @endsession

</body>

</html>

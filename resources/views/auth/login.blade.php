<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#142b45">
    <title>Masuk | SMP Negeri 1 Blang Pegayon</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { color-scheme: light; }
        * { box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; }
        h1,h2,h3,.font-heading { font-family: 'Manrope', sans-serif; }
        .login-bg {
            background-image: linear-gradient(145deg, rgba(13,35,59,.78) 4%, rgba(28,69,105,.62) 58%, rgba(13,35,59,.82) 100%), url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1500&q=85');
            background-size: cover;
            background-position: center;
            transition: background-image .7s ease-in-out;
        }
        .login-bg::after {
            content: '';
            position: absolute;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            background: linear-gradient(145deg, rgba(13,35,59,.22), rgba(13,35,59,.48));
        }
        .grid-pattern {
            background-image: linear-gradient(rgba(255,255,255,.045) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.045) 1px, transparent 1px);
            background-size: 34px 34px;
            mask-image: linear-gradient(to bottom, black, transparent 95%);
        }
        .field-wrap:focus-within { border-color: #4d83b5; box-shadow: 0 0 0 4px rgba(77,131,181,.12); background: #fff; }
        .field-wrap input:focus { outline: none; }
        /* Override warna biru/abu-abu bawaan browser saat input terisi otomatis. */
        .field-wrap input:-webkit-autofill,
        .field-wrap input:-webkit-autofill:hover,
        .field-wrap input:-webkit-autofill:focus,
        .field-wrap input:-webkit-autofill:active {
            -webkit-text-fill-color: #1e293b;
            -webkit-box-shadow: 0 0 0 1000px #fff inset;
            box-shadow: 0 0 0 1000px #fff inset;
            transition: background-color 99999s ease-out 0s;
        }
        .field-wrap input:-moz-autofill {
            box-shadow: 0 0 0 1000px #fff inset;
            color: #1e293b;
        }
        .primary-btn { box-shadow: 0 10px 22px rgba(37,85,130,.18); }
        .primary-btn:hover { box-shadow: 0 14px 26px rgba(37,85,130,.26); transform: translateY(-1px); }
        @media (prefers-reduced-motion: reduce) { *,*::before,*::after { animation-duration: .01ms !important; transition-duration: .01ms !important; } }
    </style>
</head>
<body class="min-h-screen bg-[#f4f7fb] text-slate-800 antialiased">
    <main class="min-h-screen lg:grid lg:grid-cols-[minmax(360px,0.92fr)_1.08fr]">
        <!-- Panel identitas sekolah -->
        <section class="login-bg relative isolate flex min-h-[270px] flex-col justify-between overflow-hidden px-6 py-7 text-white sm:px-10 sm:py-9 lg:min-h-screen lg:px-12 lg:py-11 xl:px-16">
            <div class="grid-pattern pointer-events-none absolute inset-0 -z-10"></div>
            <div class="pointer-events-none absolute -right-24 top-24 h-72 w-72 rounded-full bg-sky-300/10 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-28 -left-20 h-80 w-80 rounded-full bg-cyan-400/10 blur-3xl"></div>

            <a href="/home" class="relative flex w-fit items-center gap-3.5">
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl border border-white/20 bg-white/10 p-2.5 shadow-lg backdrop-blur-md sm:h-16 sm:w-16">
                    <img src="{{ asset('image/TutwuriPNG.png') }}" alt="Logo SMP Negeri 1 Blang Pegayon" class="h-full w-full object-contain">
                </span>
                <span class="block">
                    <span class="block text-[10px] font-bold uppercase tracking-[.22em] text-sky-200 sm:text-[11px]">Portal Resmi Sekolah</span>
                    <span class="mt-1 block max-w-[230px] font-heading text-sm font-extrabold leading-snug sm:text-base">SMP Negeri 1 Blang Pegayon</span>
                    <span class="mt-1 block text-xs text-slate-300">Kabupaten Gayo Lues, Aceh</span>
                </span>
            </a>

            <div class="relative mt-10 max-w-xl lg:my-auto lg:py-14">
                <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[.08] px-3.5 py-2 text-[11px] font-semibold tracking-wide text-sky-100 backdrop-blur">
                    <span class="h-2 w-2 rounded-full bg-lime-300 shadow-[0_0_12px_rgba(190,242,100,.8)]"></span>
                    NPSN 10103758 <span class="text-white/35">/</span> Layanan Digital
                </div>
                <h1 class="max-w-lg font-heading text-3xl font-extrabold leading-[1.15] tracking-tight sm:text-4xl xl:text-[48px]">
                    Satu pintu untuk<br class="hidden sm:block"> <span class="text-sky-200">layanan akademik.</span>
                </h1>
                <p class="mt-5 max-w-md text-sm leading-7 text-slate-200 sm:text-base">
                    Akses informasi dan layanan sekolah melalui portal digital yang terintegrasi untuk mendukung kegiatan belajar dan administrasi.
                </p>

                <div class="mt-8 grid max-w-md grid-cols-1 gap-3 sm:grid-cols-2">
                    <div class="flex items-center gap-3 rounded-2xl border border-white/10 bg-white/[.07] p-3.5 backdrop-blur-sm">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/10 text-sky-200"><iconify-icon icon="solar:shield-check-bold" class="text-xl"></iconify-icon></span>
                        <span><span class="block text-xs font-bold">Akses terlindungi</span><span class="mt-1 block text-[11px] text-slate-300">Login akun terverifikasi</span></span>
                    </div>
                    <div class="flex items-center gap-3 rounded-2xl border border-white/10 bg-white/[.07] p-3.5 backdrop-blur-sm">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/10 text-sky-200"><iconify-icon icon="solar:users-group-rounded-bold" class="text-xl"></iconify-icon></span>
                        <span><span class="block text-xs font-bold">Sesuai peran</span><span class="mt-1 block text-[11px] text-slate-300">Admin, guru, dan pengguna</span></span>
                    </div>
                </div>
            </div>

            <div class="relative mt-8 flex items-center justify-between border-t border-white/15 pt-5 text-[11px] text-slate-300">
                <span>Belajar · Bertumbuh · Berprestasi</span>
                <span class="hidden items-center gap-1.5 sm:inline-flex"><iconify-icon icon="solar:map-point-bold" class="text-sm text-sky-200"></iconify-icon> Aceh, Indonesia</span>
            </div>
        </section>

        <!-- Panel form login -->
        <section class="flex min-h-[calc(100vh-270px)] items-center justify-center px-5 py-10 sm:px-10 lg:min-h-screen lg:px-12 xl:px-20">
            <div class="w-full max-w-[440px]">

                <div class="mb-8">
                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-[#e8f1fa] text-[#285782]">
                        <iconify-icon icon="solar:lock-keyhole-bold-duotone" class="text-2xl"></iconify-icon>
                    </div>
                    <p class="mb-2 text-[11px] font-extrabold uppercase tracking-[.2em] text-[#4779a5]">Selamat datang kembali</p>
                    <h2 class="font-heading text-3xl font-extrabold tracking-tight text-[#172f49] sm:text-[34px]">Masuk ke akun</h2>
                    <p class="mt-3 text-sm leading-6 text-slate-500">Gunakan email dan kata sandi yang terdaftar untuk melanjutkan ke portal sekolah.</p>
                </div>

                @if (session('status'))
                    <div role="status" class="mb-5 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm text-emerald-800">
                        <iconify-icon icon="solar:check-circle-bold" class="mt-0.5 text-lg"></iconify-icon>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif
                @if ($errors->any())
                    <div role="alert" class="mb-5 flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-sm text-rose-700">
                        <iconify-icon icon="solar:danger-triangle-bold" class="mt-0.5 text-lg"></iconify-icon>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form action="{{ route('login.store') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label for="identity" class="mb-2 block text-[12px] font-bold text-slate-700">Email akun</label>
                        <div class="field-wrap flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-4 transition">
                            <iconify-icon icon="solar:letter-linear" class="shrink-0 text-xl text-slate-400"></iconify-icon>
                            <input id="identity" name="identity" type="email" value="{{ old('identity') }}" autocomplete="username" placeholder="nama@sekolah.sch.id" required autofocus class="min-w-0 w-full bg-transparent py-3.5 text-sm text-slate-800 placeholder:text-slate-400">
                        </div>
                        @error('identity')<p class="mt-2 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <div class="mb-2 flex items-center justify-between gap-3">
                            <label for="password" class="block text-[12px] font-bold text-slate-700">Kata sandi</label>
                            <span class="text-[11px] text-slate-400">Jaga kerahasiaan akun</span>
                        </div>
                        <div class="field-wrap flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-4 transition">
                            <iconify-icon icon="solar:lock-keyhole-linear" class="shrink-0 text-xl text-slate-400"></iconify-icon>
                            <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Masukkan kata sandi" required class="min-w-0 w-full bg-transparent py-3.5 text-sm text-slate-800 placeholder:text-slate-400">
                            <button type="button" id="togglePassword" aria-label="Tampilkan kata sandi" aria-pressed="false" class="shrink-0 rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-[#285782] focus:outline-none focus:ring-2 focus:ring-[#8db6da]">
                                <iconify-icon id="eyeIcon" icon="solar:eye-linear" class="block text-xl"></iconify-icon>
                            </button>
                        </div>
                        @error('password')<p class="mt-2 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
                    </div>

                    <label class="flex cursor-pointer select-none items-center gap-2.5 py-1 text-sm text-slate-600">
                        <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 text-[#285782] focus:ring-[#285782]" {{ old('remember') ? 'checked' : '' }}>
                        Ingat saya di perangkat ini
                    </label>

                    <button type="submit" class="primary-btn group flex w-full items-center justify-center gap-2.5 rounded-xl bg-[#285782] px-5 py-4 text-sm font-bold text-white transition duration-200 hover:bg-[#1d456b] focus:outline-none focus:ring-4 focus:ring-blue-200">
                        Masuk
                        <iconify-icon icon="solar:arrow-right-linear" class="text-lg transition-transform group-hover:translate-x-1"></iconify-icon>
                    </button>
                </form>

                <div class="mt-7 border-t border-slate-200 pt-5">
                    <p class="text-center text-sm text-slate-500">Belum punya akun? <a href="{{ route('register') }}" class="font-bold text-[#285782] transition hover:text-[#1d456b] hover:underline">Daftar sekarang</a></p>
                    <p class="mt-4 text-center text-xs leading-6 text-slate-500">Mengalami kendala saat masuk? Hubungi administrator sekolah untuk bantuan akses akun.</p>
                    <p class="mt-5 text-center text-[11px] text-slate-400">© {{ date('Y') }} SMP Negeri 1 Blang Pegayon</p>
                </div>
            </div>
        </section>
    </main>

    <script>
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');
        const eyeIcon = document.getElementById('eyeIcon');

        // Ganti foto panel kiri secara berkala dengan foto lingkungan sekolah.
        const loginPanel = document.querySelector('.login-bg');
        const schoolPhotos = [
            'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1500&q=85',
            'https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=1500&q=85',
            'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1500&q=85',
            'https://images.unsplash.com/photo-1560785496-3c9d27877182?auto=format&fit=crop&w=1500&q=85'
        ];
        let currentSchoolPhoto = 0;
        window.setInterval(() => {
            currentSchoolPhoto = (currentSchoolPhoto + 1) % schoolPhotos.length;
            loginPanel.style.backgroundImage = `linear-gradient(145deg, rgba(13,35,59,.78) 4%, rgba(28,69,105,.62) 58%, rgba(13,35,59,.82) 100%), url('${schoolPhotos[currentSchoolPhoto]}')`;
        }, 6000);

        togglePassword.addEventListener('click', () => {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';
            eyeIcon.setAttribute('icon', isHidden ? 'solar:eye-closed-linear' : 'solar:eye-linear');
            togglePassword.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            togglePassword.setAttribute('aria-pressed', String(isHidden));
        });
    </script>
</body>
</html>

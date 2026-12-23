<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#142b45">
    <title>Daftar Akun | SMP Negeri 1 Blang Pegayon</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root{color-scheme:light}*{box-sizing:border-box}html,body{height:100%;margin:0;overflow:hidden}body{font-family:'DM Sans',sans-serif}h1,h2,h3,.font-heading{font-family:'Manrope',sans-serif}
        .register-form-panel{height:100vh;min-height:0;padding-top:clamp(12px,2.2vh,28px)!important;padding-bottom:clamp(12px,2.2vh,28px)!important}
        .register-form-content{max-height:100%;overflow:visible;transform:scale(var(--form-scale,1));transform-origin:center center}
        @media(max-height:850px) and (min-width:1024px){.register-form-content{--form-scale:.91}.register-form-content .brand-link{margin-bottom:1rem}.register-form-content .intro-block{margin-bottom:1rem}.register-form-content .intro-icon{margin-bottom:.5rem}.register-form-content .intro-copy{margin-top:.4rem}.register-form-content form{gap:.65rem}.register-form-content .field-wrap input{padding-top:.65rem;padding-bottom:.65rem}.register-form-content .field-label{margin-bottom:.35rem}.register-form-content .footer-link{margin-top:.8rem!important}.register-form-content .copyright{margin-top:.7rem!important}}
        @media(max-height:740px) and (min-width:1024px){.register-form-content{--form-scale:.82}.register-form-content .brand-link{margin-bottom:.6rem}.register-form-content .intro-block{margin-bottom:.65rem}.register-form-content .intro-icon{display:none}.register-form-content form{gap:.45rem}.register-form-content .field-wrap input{padding-top:.5rem;padding-bottom:.5rem}.register-form-content .help-copy{font-size:10px;line-height:1.3}.register-form-content .footer-link{margin-top:.5rem!important}.register-form-content .copyright{margin-top:.5rem!important}}
        @media(max-width:1023px){html,body{height:auto;min-height:100%;overflow:auto}.register-form-panel{height:auto;min-height:100vh}.register-form-content{transform:none}}
        .photo-panel{background-size:cover;background-position:center;transition:background-image .7s ease-in-out;position:relative;isolation:isolate}
        .photo-panel:before{content:'';position:absolute;inset:0;z-index:-1;background:linear-gradient(145deg,rgba(13,35,59,.80) 4%,rgba(28,69,105,.64) 58%,rgba(13,35,59,.84) 100%)}
        .field-wrap:focus-within{border-color:#4d83b5;box-shadow:0 0 0 4px rgba(77,131,181,.12)}.field-wrap input:focus{outline:none}
        .field-wrap input:-webkit-autofill,.field-wrap input:-webkit-autofill:hover,.field-wrap input:-webkit-autofill:focus{-webkit-text-fill-color:#1e293b;-webkit-box-shadow:0 0 0 1000px #fff inset;box-shadow:0 0 0 1000px #fff inset;transition:background-color 99999s ease-out 0s}
        .submit-btn{box-shadow:0 10px 22px rgba(37,85,130,.18)}.submit-btn:hover{box-shadow:0 14px 26px rgba(37,85,130,.26);transform:translateY(-1px)}
        @media(prefers-reduced-motion:reduce){*,*::before,*::after{animation-duration:.01ms!important;transition-duration:.01ms!important}}
    </style>
</head>
<body class="min-h-screen bg-white text-slate-800 antialiased">
    <main class="min-h-screen lg:grid lg:grid-cols-[1.08fr_minmax(360px,0.92fr)]">
        <!-- Form pendaftaran di sebelah kiri -->
        <section class="register-form-panel flex min-h-screen items-center justify-center px-5 py-10 sm:px-10 lg:px-12 xl:px-16">
            <div class="register-form-content w-full max-w-[470px]">
                <a href="/home" class="brand-link mb-6 inline-flex items-center gap-3">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl border border-slate-100 bg-[#f1f6fb] p-2.5"><img src="{{ asset('image/TutwuriPNG.png') }}" alt="Logo sekolah" class="h-full w-full object-contain"></span>
                    <span><span class="block text-[10px] font-extrabold uppercase tracking-[.18em] text-[#4779a5]">Portal Resmi Sekolah</span><span class="mt-1 block font-heading text-sm font-extrabold text-[#172f49]">SMP Negeri 1 Blang Pegayon</span></span>
                </a>

                <div class="mb-7">
                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-[#e8f1fa] text-[#285782]"><iconify-icon icon="solar:user-plus-bold-duotone" class="text-2xl"></iconify-icon></div>
                    <p class="mb-2 text-[11px] font-extrabold uppercase tracking-[.2em] text-[#4779a5]">Mulai dari sini</p>
                    <h1 class="font-heading text-3xl font-extrabold tracking-tight text-[#172f49] sm:text-[34px]">Buat akun baru</h1>
                    <p class="mt-3 text-sm leading-6 text-slate-500">Daftarkan akun untuk mengakses layanan dan informasi portal sekolah.</p>
                </div>

                @if ($errors->any())
                    <div role="alert" class="mb-5 flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-sm text-rose-700"><iconify-icon icon="solar:danger-triangle-bold" class="mt-0.5 text-lg"></iconify-icon><span>{{ $errors->first() }}</span></div>
                @endif

                <form action="{{ route('register.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="name" class="mb-2 block text-[12px] font-bold text-slate-700">Nama lengkap</label>
                        <div class="field-wrap flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-4 transition"><iconify-icon icon="solar:user-linear" class="shrink-0 text-xl text-slate-400"></iconify-icon><input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" placeholder="Masukkan nama lengkap" required autofocus class="min-w-0 w-full bg-transparent py-3.5 text-sm text-slate-800 placeholder:text-slate-400"></div>
                        @error('name')<p class="mt-2 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="email" class="mb-2 block text-[12px] font-bold text-slate-700">Email aktif</label>
                        <div class="field-wrap flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-4 transition"><iconify-icon icon="solar:letter-linear" class="shrink-0 text-xl text-slate-400"></iconify-icon><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" placeholder="nama@email.com" required class="min-w-0 w-full bg-transparent py-3.5 text-sm text-slate-800 placeholder:text-slate-400"></div>
                        @error('email')<p class="mt-2 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="password" class="mb-2 block text-[12px] font-bold text-slate-700">Kata sandi</label>
                        <div class="field-wrap flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-4 transition"><iconify-icon icon="solar:lock-keyhole-linear" class="shrink-0 text-xl text-slate-400"></iconify-icon><input id="password" name="password" type="password" autocomplete="new-password" placeholder="Minimal 8 karakter" minlength="8" required class="min-w-0 w-full bg-transparent py-3.5 text-sm text-slate-800 placeholder:text-slate-400"><button type="button" data-toggle-password="password" aria-label="Tampilkan kata sandi" class="shrink-0 rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-[#285782]"><iconify-icon icon="solar:eye-linear" class="text-xl"></iconify-icon></button></div>
                        @error('password')<p class="mt-2 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror</div>
                    <div>
                        <label for="password_confirmation" class="mb-2 block text-[12px] font-bold text-slate-700">Konfirmasi kata sandi</label>
                        <div class="field-wrap flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-4 transition"><iconify-icon icon="solar:shield-check-linear" class="shrink-0 text-xl text-slate-400"></iconify-icon><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" placeholder="Ulangi kata sandi" required class="min-w-0 w-full bg-transparent py-3.5 text-sm text-slate-800 placeholder:text-slate-400"><button type="button" data-toggle-password="password_confirmation" aria-label="Tampilkan konfirmasi kata sandi" class="shrink-0 rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-[#285782]"><iconify-icon icon="solar:eye-linear" class="text-xl"></iconify-icon></button></div>
                    </div>
                    <p class="flex items-start gap-2 pt-1 text-xs leading-5 text-slate-500"><iconify-icon icon="solar:info-circle-linear" class="mt-0.5 shrink-0 text-base text-[#4779a5]"></iconify-icon>Akun yang dibuat melalui halaman ini memiliki akses sebagai pengguna. Hak akses admin dan guru dikelola oleh administrator sekolah.</p>
                    <button type="submit" class="submit-btn group flex w-full items-center justify-center gap-2.5 rounded-xl bg-[#285782] px-5 py-4 text-sm font-bold text-white transition duration-200 hover:-translate-y-0.5 hover:bg-[#1d456b] focus:outline-none focus:ring-4 focus:ring-blue-200">Buat akun <iconify-icon icon="solar:arrow-right-linear" class="text-lg transition-transform group-hover:translate-x-1"></iconify-icon></button>
                </form>

                <p class="mt-6 text-center text-sm text-slate-500">Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-[#285782] hover:text-[#1d456b]">Masuk di sini</a></p>
                <p class="mt-6 border-t border-slate-200 pt-4 text-center text-[11px] text-slate-400">© {{ date('Y') }} SMP Negeri 1 Blang Pegayon</p>
            </div>
        </section>

        <!-- Foto sekolah di sebelah kanan -->
        <section class="photo-panel relative hidden min-h-screen flex-col justify-between overflow-hidden px-10 py-10 text-white lg:flex xl:px-14" style="background-image:url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1500&q=85')">
            <div class="relative z-10 flex items-center gap-3"><span class="flex h-12 w-12 items-center justify-center rounded-2xl border border-white/20 bg-white/10 p-2.5 backdrop-blur"><img src="{{ asset('image/TutwuriPNG.png') }}" alt="Logo sekolah" class="h-full w-full object-contain"></span><span><span class="block text-[10px] font-bold uppercase tracking-[.2em] text-sky-200">NPSN 10103758</span><span class="mt-1 block font-heading text-sm font-extrabold">SMP Negeri 1 Blang Pegayon</span></span></div>
            <div class="relative z-10 my-auto max-w-xl py-16">
                <span class="mb-5 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3.5 py-2 text-[11px] font-semibold tracking-wide text-sky-100 backdrop-blur"><span class="h-2 w-2 rounded-full bg-lime-300"></span> Tumbuh bersama pendidikan</span>
                <h2 class="font-heading text-4xl font-extrabold leading-tight tracking-tight xl:text-5xl">Langkah kecil hari ini, <span class="text-sky-200">masa depan lebih berarti.</span></h2>
                <p class="mt-5 max-w-md text-sm leading-7 text-slate-200">Bergabunglah dengan portal sekolah untuk mendapatkan informasi dan layanan pendidikan dalam satu tempat.</p>
                <div class="mt-8 flex flex-wrap gap-3"><span class="inline-flex items-center gap-2 rounded-xl border border-white/15 bg-white/10 px-3.5 py-3 text-xs font-semibold backdrop-blur"><iconify-icon icon="solar:book-2-bold" class="text-lg text-sky-200"></iconify-icon> Informasi akademik</span><span class="inline-flex items-center gap-2 rounded-xl border border-white/15 bg-white/10 px-3.5 py-3 text-xs font-semibold backdrop-blur"><iconify-icon icon="solar:users-group-rounded-bold" class="text-lg text-sky-200"></iconify-icon> Komunitas sekolah</span></div>
            </div>
            <div class="relative z-10 flex items-center justify-between border-t border-white/20 pt-5 text-[11px] text-slate-200"><span>Belajar · Bertumbuh · Berprestasi</span><span>Aceh, Indonesia</span></div>
        </section>
    </main>
    <script>
        const schoolPhotos = [
            'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1500&q=85',
            'https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=1500&q=85',
            'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1500&q=85',
            'https://images.unsplash.com/photo-1560785496-3c9d27877182?auto=format&fit=crop&w=1500&q=85'
        ];
        const photoPanel = document.querySelector('.photo-panel');
        let photoIndex = 0;
        window.setInterval(() => {
            photoIndex = (photoIndex + 1) % schoolPhotos.length;
            photoPanel.style.backgroundImage = `url('${schoolPhotos[photoIndex]}')`;
        }, 6000);
        document.querySelectorAll('[data-toggle-password]').forEach(button => {
            button.addEventListener('click', () => {
                const input = document.getElementById(button.dataset.togglePassword);
                const visible = input.type === 'password';
                input.type = visible ? 'text' : 'password';
                button.querySelector('iconify-icon').setAttribute('icon', visible ? 'solar:eye-closed-linear' : 'solar:eye-linear');
                button.setAttribute('aria-label', visible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            });
        });
    </script>
</body>
</html>

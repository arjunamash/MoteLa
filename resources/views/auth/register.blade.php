<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar - {{ config('app.name', 'Hotelku') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-white font-['DM_Sans',sans-serif] text-[#12263a] antialiased">
<div class="grid min-h-screen grid-rows-[auto_1fr] lg:grid-cols-[1.15fr_1fr] lg:grid-rows-1">

    {{-- ===== Sisi hotel (jadi header di mobile, tetap menempel di desktop) ===== --}}
    <aside class="relative flex min-h-[200px] flex-col justify-between overflow-hidden bg-[#12263a] px-6 pb-16 pt-6 text-white lg:sticky lg:top-0 lg:h-screen lg:self-start lg:px-14 lg:py-12">
        {{-- Ganti dengan foto Anda, mis. {{ asset('images/hotel.jpg') }} --}}
        <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1400&q=80"
             alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-cover">
        <div class="absolute inset-0 bg-[linear-gradient(to_top,rgba(10,30,48,.92)_8%,rgba(10,30,48,.35)_60%,rgba(10,30,48,.55))]"></div>

        <a href="/" class="relative flex items-center gap-3 font-['Fraunces',serif] text-[1.4rem] font-bold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/60">
            <span class="grid h-10 w-10 place-items-center rounded-[10px] bg-[#b8893b]" aria-hidden="true">
                <svg class="h-[22px] w-[22px]" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21V7a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v14M15 11h4a2 2 0 0 1 2 2v8M3 21h18M8 9h2M8 13h2M8 17h2"/></svg>
            </span>
            {{ config('app.name', 'Hotelku') }}
        </a>

        <div class="relative">
            <h1 class="max-w-[16ch] font-['Fraunces',serif] text-[1.75rem] font-bold leading-[1.1] tracking-tight lg:text-5xl">
                Satu akun untuk semua pemesanan.
            </h1>
            <p class="mt-4 hidden max-w-[42ch] leading-relaxed text-white/85 lg:block">
                Daftar untuk menyimpan riwayat menginap dan memesan kamar berikutnya dengan lebih cepat.
            </p>

            <ul class="mt-7 hidden gap-3 font-medium lg:grid">
                @foreach (['Data tamu tersimpan, pesan lebih cepat', 'Ubah atau batalkan pemesanan dari satu tempat', 'Harga khusus anggota di hotel pilihan'] as $perk)
                    <li class="flex items-center gap-2.5">
                        <svg class="h-5 w-5 flex-none text-[#d9a54c]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                        {{ $perk }}
                    </li>
                @endforeach
            </ul>
        </div>
    </aside>

    {{-- ===== Form register (lembar putih di mobile) ===== --}}
    <main class="relative -mt-8 rounded-t-3xl bg-white px-6 pb-10 pt-8 lg:mt-0 lg:flex lg:items-center lg:justify-center lg:rounded-none lg:px-7 lg:py-10">
        <div class="mx-auto w-full max-w-[400px]">
            <h2 class="font-['Fraunces',serif] text-[1.65rem] font-bold leading-tight lg:text-[2rem]">Buat akun baru</h2>
            <p class="mb-7 mt-2 leading-normal text-slate-500">Hanya butuh satu menit.</p>

            <form method="POST" action="{{ route('register.store') }}" id="registerForm">
                @csrf

                {{-- Nama lengkap --}}
                <div class="mb-[18px]">
                    <label for="name" class="mb-2 block text-sm font-semibold">Nama lengkap</label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                               placeholder="Sesuai identitas Anda" autocomplete="name" required autofocus
                               @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                               class="h-[52px] w-full rounded-[10px] border-[1.5px] bg-slate-50 pl-11 pr-4 text-base text-[#12263a] transition placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#0e6ba8]/20 {{ $errors->has('name') ? 'border-red-600' : 'border-slate-300 focus:border-[#0e6ba8]' }}">
                    </div>
                    @error('name')
                        <p id="name-error" class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="mb-[18px]">
                    <label for="email" class="mb-2 block text-sm font-semibold">Email</label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               placeholder="nama@email.com" autocomplete="email" required
                               @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                               class="h-[52px] w-full rounded-[10px] border-[1.5px] bg-slate-50 pl-11 pr-4 text-base text-[#12263a] transition placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#0e6ba8]/20 {{ $errors->has('email') ? 'border-red-600' : 'border-slate-300 focus:border-[#0e6ba8]' }}">
                    </div>
                    @error('email')
                        <p id="email-error" class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Kata sandi --}}
                <div class="mb-[18px]">
                    <label for="password" class="mb-2 block text-sm font-semibold">Kata sandi</label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                        <input type="password" id="password" name="password"
                               placeholder="Minimal 8 karakter" autocomplete="new-password" minlength="8" required
                               aria-describedby="pwHint{{ $errors->has('password') ? ' password-error' : '' }}"
                               @error('password') aria-invalid="true" @enderror
                               class="h-[52px] w-full rounded-[10px] border-[1.5px] bg-slate-50 pl-11 pr-12 text-base text-[#12263a] transition placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#0e6ba8]/20 {{ $errors->has('password') ? 'border-red-600' : 'border-slate-300 focus:border-[#0e6ba8]' }}">
                        <button type="button" data-toggle-pw="password" aria-label="Tampilkan kata sandi"
                                class="absolute right-1.5 top-1/2 grid h-10 w-10 -translate-y-1/2 place-items-center rounded-lg text-slate-500 hover:text-[#12263a] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0e6ba8]/40">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>

                    {{-- Indikator kekuatan kata sandi --}}
                    <div id="pwMeter" class="mt-2.5 grid grid-cols-4 gap-1.5" aria-hidden="true">
                        <span data-bar class="h-1 rounded-full bg-slate-200 transition-colors"></span>
                        <span data-bar class="h-1 rounded-full bg-slate-200 transition-colors"></span>
                        <span data-bar class="h-1 rounded-full bg-slate-200 transition-colors"></span>
                        <span data-bar class="h-1 rounded-full bg-slate-200 transition-colors"></span>
                    </div>
                    <p id="pwHint" aria-live="polite" class="mt-1.5 text-sm text-slate-500">Gunakan huruf besar, huruf kecil, dan angka.</p>
                    @error('password')
                        <p id="password-error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Ulangi kata sandi --}}
                <div class="mb-[18px]">
                    <label for="password_confirmation" class="mb-2 block text-sm font-semibold">Ulangi kata sandi</label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/><path d="m9.5 16 1.8 1.8 3.2-3.6"/></svg>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               placeholder="Ketik ulang kata sandi" autocomplete="new-password" required
                               aria-describedby="matchHint"
                               class="h-[52px] w-full rounded-[10px] border-[1.5px] border-slate-300 bg-slate-50 pl-11 pr-12 text-base text-[#12263a] transition placeholder:text-slate-400 focus:border-[#0e6ba8] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#0e6ba8]/20">
                        <button type="button" data-toggle-pw="password_confirmation" aria-label="Tampilkan kata sandi"
                                class="absolute right-1.5 top-1/2 grid h-10 w-10 -translate-y-1/2 place-items-center rounded-lg text-slate-500 hover:text-[#12263a] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0e6ba8]/40">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <p id="matchHint" aria-live="polite" class="mt-1.5 hidden text-sm text-red-600">Kata sandi belum sama.</p>
                </div>

                {{-- Persetujuan --}}
                <div class="mb-6 mt-1">
                    <label class="flex cursor-pointer items-start gap-2.5 text-[.92rem] leading-snug text-slate-500">
                        <input type="checkbox" name="terms" value="1" required {{ old('terms') ? 'checked' : '' }}
                               class="mt-0.5 h-[18px] w-[18px] flex-none rounded accent-[#0e6ba8]">
                        <span>
                            Saya menyetujui
                            <a href="#" class="font-semibold text-[#0e6ba8] hover:underline">Syarat &amp; Ketentuan</a>
                            dan
                            <a href="#" class="font-semibold text-[#0e6ba8] hover:underline">Kebijakan Privasi</a>.
                        </span>
                    </label>
                    @error('terms')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" id="submitBtn"
                        class="flex h-[52px] w-full items-center justify-center rounded-[10px] bg-[#0e6ba8] text-base font-semibold text-white transition hover:bg-[#0a557f] focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-[#0e6ba8]/30 disabled:cursor-wait disabled:opacity-70">
                    Buat akun
                </button>
            </form>

            <div class="my-[22px] flex items-center gap-3 text-sm text-slate-500 before:h-px before:flex-1 before:bg-slate-200 after:h-px after:flex-1 after:bg-slate-200">atau</div>

            {{-- Ganti href dengan route Socialite Anda, mis. route('auth.google') --}}
            <a href="{{ route('google.login') }}"
               class="flex h-[52px] w-full items-center justify-center gap-2.5 rounded-[10px] border-[1.5px] border-slate-300 bg-white font-semibold text-[#12263a] transition hover:border-[#12263a] focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-[#0e6ba8]/20">
                <svg class="h-5 w-5" viewBox="0 0 48 48" aria-hidden="true"><path fill="#EA4335" d="M24 9.5c3.5 0 6.6 1.2 9.1 3.6l6.8-6.8C35.8 2.4 30.3 0 24 0 14.6 0 6.5 5.4 2.6 13.2l7.9 6.1C12.4 13.6 17.7 9.5 24 9.5z"/><path fill="#4285F4" d="M46.5 24.5c0-1.6-.1-3.1-.4-4.5H24v9h12.7c-.6 3-2.3 5.5-4.8 7.2l7.6 5.9c4.4-4.1 7-10.1 7-17.6z"/><path fill="#FBBC05" d="M10.5 28.7A14.5 14.5 0 0 1 9.5 24c0-1.6.3-3.2.8-4.7l-7.9-6.1A24 24 0 0 0 0 24c0 3.9.9 7.5 2.6 10.8l7.9-6.1z"/><path fill="#34A853" d="M24 48c6.5 0 11.9-2.1 15.9-5.8l-7.6-5.9c-2.1 1.4-4.9 2.3-8.3 2.3-6.3 0-11.6-4.1-13.5-9.8l-7.9 6.1C6.5 42.6 14.6 48 24 48z"/></svg>
                Daftar dengan Google
            </a>

            <p class="mt-7 text-center text-[.95rem] text-slate-500">
                Sudah punya akun?
                <a href="/login" class="font-semibold text-[#0e6ba8] hover:underline">Masuk</a>
            </p>
        </div>
    </main>
</div>

<script>
    const pw = document.getElementById('password');
    const confirmPw = document.getElementById('password_confirmation');
    const hint = document.getElementById('pwHint');
    const matchHint = document.getElementById('matchHint');
    const bars = document.querySelectorAll('#pwMeter [data-bar]');

    // Tampilkan / sembunyikan kata sandi (berlaku untuk kedua kolom)
    document.querySelectorAll('[data-toggle-pw]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.togglePw);
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
    });

    // Indikator kekuatan kata sandi
    const fills = ['bg-red-500', 'bg-amber-500', 'bg-emerald-500', 'bg-emerald-600'];
    const labels = ['', 'Lemah', 'Cukup', 'Kuat', 'Sangat kuat'];
    const defaultHint = hint.textContent;

    function strength(v) {
        if (!v) return 0;
        let s = 0;
        if (v.length >= 8) s++;
        if (/[a-z]/.test(v) && /[A-Z]/.test(v)) s++;
        if (/\d/.test(v)) s++;
        if (/[^A-Za-z0-9]/.test(v) || v.length >= 12) s++;
        return Math.max(s, 1);
    }

    pw.addEventListener('input', () => {
        const level = strength(pw.value);
        bars.forEach((bar, i) => {
            bar.classList.remove('bg-slate-200', ...fills);
            bar.classList.add(i < level ? fills[level - 1] : 'bg-slate-200');
        });
        hint.textContent = level ? 'Kekuatan: ' + labels[level] : defaultHint;
        if (touched) checkMatch();
    });

    // Cek kesamaan kata sandi (muncul setelah kolom ulangi disentuh)
    let touched = false;
    function checkMatch() {
        const mismatch = confirmPw.value !== '' && confirmPw.value !== pw.value;
        matchHint.classList.toggle('hidden', !mismatch);
        confirmPw.classList.toggle('border-red-600', mismatch);
        confirmPw.classList.toggle('border-slate-300', !mismatch);
    }
    confirmPw.addEventListener('blur', () => { touched = true; checkMatch(); });
    confirmPw.addEventListener('input', () => { if (touched) checkMatch(); });

    // Cegah kirim ganda + validasi sederhana di sisi klien
    document.getElementById('registerForm').addEventListener('submit', (e) => {
        touched = true;
        checkMatch();
        if (confirmPw.value !== pw.value) {
            e.preventDefault();
            confirmPw.focus();
            return;
        }
        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.textContent = 'Membuat akun...';
    });
</script>
</body>
</html>
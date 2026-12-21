<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk - {{ config('app.name', 'Hotelku') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-white font-['DM_Sans',sans-serif] text-[#12263a] antialiased">
<div class="grid min-h-screen grid-rows-[auto_1fr] lg:grid-cols-[1.15fr_1fr] lg:grid-rows-1">

    {{-- ===== Sisi hotel (jadi header di mobile) ===== --}}
    <aside class="relative flex min-h-[240px] flex-col justify-between overflow-hidden bg-[#12263a] px-6 pb-16 pt-6 text-white lg:min-h-screen lg:px-14 lg:py-12">
        {{-- Ganti dengan foto Anda, mis. {{ asset('images/hotel.jpg') }} --}}
        <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1400&q=80"
             alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-cover">
        <div class="absolute inset-0 bg-[linear-gradient(to_top,rgba(10,30,48,.92)_8%,rgba(10,30,48,.35)_60%,rgba(10,30,48,.55))]"></div>

        <div class="relative flex items-center gap-3 font-['Fraunces',serif] text-[1.4rem] font-bold">
            <span class="grid h-10 w-10 place-items-center rounded-[10px] bg-[#b8893b]" aria-hidden="true">
                <svg class="h-[22px] w-[22px]" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21V7a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v14M15 11h4a2 2 0 0 1 2 2v8M3 21h18M8 9h2M8 13h2M8 17h2"/></svg>
            </span>
            {{ config('app.name', 'Hotelku') }}
        </div>

        <div class="relative">
            <h1 class="max-w-[15ch] font-['Fraunces',serif] text-[1.75rem] font-bold leading-[1.1] tracking-tight lg:text-5xl">
                Kamar nyaman, tinggal pesan.
            </h1>
            <p class="mt-4 hidden max-w-[42ch] leading-relaxed text-white/85 lg:block">
                Masuk untuk melihat pemesanan Anda, mengubah tanggal menginap, dan memesan kamar berikutnya.
            </p>

            <ul class="mt-7 hidden gap-3 font-medium lg:grid">
                @foreach (['Pembatalan gratis di banyak hotel', 'Harga sudah termasuk pajak', 'Bukti pemesanan langsung ke email'] as $perk)
                    <li class="flex items-center gap-2.5">
                        <svg class="h-5 w-5 flex-none text-[#d9a54c]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        {{ $perk }}
                    </li>
                @endforeach
            </ul>
        </div>
    </aside>

    {{-- ===== Form login (lembar putih di mobile) ===== --}}
    <main class="relative -mt-8 rounded-t-3xl bg-white px-6 pb-10 pt-8 lg:mt-0 lg:flex lg:items-center lg:justify-center lg:rounded-none lg:px-7 lg:py-10">
        <div class="mx-auto w-full max-w-[400px]">
            <h2 class="font-['Fraunces',serif] text-[1.65rem] font-bold leading-tight lg:text-[2rem]">Masuk ke akun Anda</h2>
            <p class="mb-7 mt-2 leading-normal text-slate-500">Gunakan email dan kata sandi yang terdaftar.</p>

            @if (session('status'))
                <div role="status" class="mb-5 rounded-[10px] border border-emerald-200 bg-emerald-50 px-3.5 py-3 text-sm text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="mb-5 rounded-[10px] border border-red-200 bg-red-50 px-3.5 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="/login" id="loginForm">
                @csrf

                {{-- Email --}}
                <div class="mb-[18px]">
                    <label for="email" class="mb-2 block text-sm font-semibold">Email</label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               placeholder="nama@email.com" autocomplete="email" required autofocus
                               class="h-[52px] w-full rounded-[10px] border-[1.5px] bg-slate-50 pl-11 pr-4 text-base text-[#12263a] transition placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#0e6ba8]/20 {{ $errors->has('email') ? 'border-red-600' : 'border-slate-300 focus:border-[#0e6ba8]' }}">
                    </div>
                </div>

                {{-- Kata sandi --}}
                <div class="mb-[18px]">
                    <label for="password" class="mb-2 block text-sm font-semibold">Kata sandi</label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                        <input type="password" id="password" name="password"
                               placeholder="Masukkan kata sandi" autocomplete="current-password" required
                               class="h-[52px] w-full rounded-[10px] border-[1.5px] bg-slate-50 pl-11 pr-12 text-base text-[#12263a] transition placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#0e6ba8]/20 {{ $errors->has('password') ? 'border-red-600' : 'border-slate-300 focus:border-[#0e6ba8]' }}">
                        <button type="button" id="togglePw" aria-label="Tampilkan kata sandi"
                                class="absolute right-1.5 top-1/2 grid h-10 w-10 -translate-y-1/2 place-items-center rounded-lg text-slate-500 hover:text-[#12263a] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0e6ba8]/40">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>

                {{-- Ingat saya + lupa sandi --}}
                <div class="mb-6 mt-1 flex items-center justify-between gap-3 text-[.92rem]">
                    <label class="flex cursor-pointer items-center gap-2 text-slate-500">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}
                               class="h-[18px] w-[18px] rounded accent-[#0e6ba8]">
                        Ingat saya
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="font-semibold text-[#0e6ba8] hover:underline">Lupa kata sandi?</a>
                    @endif
                </div>

                <button type="submit" id="submitBtn"
                        class="flex h-[52px] w-full items-center justify-center rounded-[10px] bg-[#0e6ba8] text-base font-semibold text-white transition hover:bg-[#0a557f] focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-[#0e6ba8]/30 disabled:cursor-wait disabled:opacity-70">
                    Masuk
                </button>
            </form>

            <div class="my-[22px] flex items-center gap-3 text-sm text-slate-500 before:h-px before:flex-1 before:bg-slate-200 after:h-px after:flex-1 after:bg-slate-200">atau</div>

            {{-- Ganti href dengan route Socialite Anda, mis. route('auth.google') --}}
            <a href="{{ route('google.login') }}"
               class="flex h-[52px] w-full items-center justify-center gap-2.5 rounded-[10px] border-[1.5px] border-slate-300 bg-white font-semibold text-[#12263a] transition hover:border-[#12263a] focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-[#0e6ba8]/20">
                <svg class="h-5 w-5" viewBox="0 0 48 48" aria-hidden="true"><path fill="#EA4335" d="M24 9.5c3.5 0 6.6 1.2 9.1 3.6l6.8-6.8C35.8 2.4 30.3 0 24 0 14.6 0 6.5 5.4 2.6 13.2l7.9 6.1C12.4 13.6 17.7 9.5 24 9.5z"/><path fill="#4285F4" d="M46.5 24.5c0-1.6-.1-3.1-.4-4.5H24v9h12.7c-.6 3-2.3 5.5-4.8 7.2l7.6 5.9c4.4-4.1 7-10.1 7-17.6z"/><path fill="#FBBC05" d="M10.5 28.7A14.5 14.5 0 0 1 9.5 24c0-1.6.3-3.2.8-4.7l-7.9-6.1A24 24 0 0 0 0 24c0 3.9.9 7.5 2.6 10.8l7.9-6.1z"/><path fill="#34A853" d="M24 48c6.5 0 11.9-2.1 15.9-5.8l-7.6-5.9c-2.1 1.4-4.9 2.3-8.3 2.3-6.3 0-11.6-4.1-13.5-9.8l-7.9 6.1C6.5 42.6 14.6 48 24 48z"/></svg>
                Masuk dengan Google
            </a>

            @if (Route::has('register'))
                <p class="mt-7 text-center text-[.95rem] text-slate-500">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-semibold text-[#0e6ba8] hover:underline">Daftar gratis</a>
                </p>
            @endif
        </div>
    </main>
</div>

<script>
    const pw = document.getElementById('password');
    const toggle = document.getElementById('togglePw');

    toggle.addEventListener('click', () => {
        const show = pw.type === 'password';
        pw.type = show ? 'text' : 'password';
        toggle.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });

    document.getElementById('loginForm').addEventListener('submit', () => {
        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.textContent = 'Memproses...';
    });
</script>
</body>
</html>
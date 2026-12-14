@extends('layouts.guest')

@section('title', 'Masuk Sistem')

@section('content')
<div class="min-h-screen grid lg:grid-cols-12 relative">
    {{-- Left Panel: Swiss Architectural Brand & Workflow Showcase (Desktop) --}}
    <section
        aria-label="Informasi Sistem PARKEER"
        class="hidden lg:flex lg:col-span-7 flex-col justify-between p-10 xl:p-14 bg-slate-900 text-slate-50 dark:bg-slate-950 border-r border-slate-800 relative overflow-hidden"
    >
        {{-- Subtle Swiss Architectural Grid Pattern --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 opacity-20"
            style="background-image: linear-gradient(to right, rgba(148, 163, 184, 0.14) 1px, transparent 1px), linear-gradient(to bottom, rgba(148, 163, 184, 0.14) 1px, transparent 1px); background-size: 48px 48px;"
        ></div>
        {{-- Top Cobalt Blue Architectural Accent Line --}}
        <div aria-hidden="true" class="absolute top-0 inset-x-0 h-1 bg-blue-600"></div>

        {{-- Brand Header --}}
        <div class="relative z-10 flex items-center justify-between">
            <x-brand-logo size="lg" :showTagline="true" :inverted="true" />
            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border border-slate-700 bg-slate-800/80 text-xs font-mono font-semibold text-emerald-400">
                <span class="w-2 h-2 rounded-full bg-emerald-400" aria-hidden="true"></span>
                POS TUNAI AKTIF
            </span>
        </div>

        {{-- Main Architectural Copy & Workflow Highlights --}}
        <div class="relative z-10 max-w-xl my-auto py-10">
            <p class="font-mono text-xs font-semibold uppercase tracking-[0.2em] text-blue-400 mb-3">
                Manajemen Gerbang &amp; Kas Parkir
            </p>
            <h1 class="text-3xl xl:text-4xl font-extrabold tracking-tight text-slate-50 leading-tight">
                Kendali operasional parkir yang presisi, cepat, dan siap audit.
            </h1>
            <p class="mt-4 text-sm xl:text-base text-slate-300 leading-relaxed">
                Dirancang khusus untuk kecepatan transaksi petugas gerbang, transparansi setoran tunai, dan pemantauan okupansi zona secara langsung.
            </p>

            {{-- Swiss Hairline 3-Row Workflow Highlights --}}
            <div class="mt-8 border-t border-slate-800 divide-y divide-slate-800">
                <div class="py-4 flex items-start gap-4">
                    <span class="font-mono text-xs font-bold text-blue-400 pt-0.5 tabular-nums">01</span>
                    <div class="w-9 h-9 rounded-lg bg-slate-800 border border-slate-700 text-blue-400 flex items-center justify-center shrink-0">
                        <x-icon name="ticket" class="w-4 h-4" />
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-100">Karcis Thermal 80mm &amp; Barcode</h2>
                        <p class="text-xs text-slate-400 mt-0.5 leading-relaxed">
                            Pencatatan plat nomor dan zona parkir langsung menghasilkan kode tiket serta barcode siap cetak.
                        </p>
                    </div>
                </div>

                <div class="py-4 flex items-start gap-4">
                    <span class="font-mono text-xs font-bold text-emerald-400 pt-0.5 tabular-nums">02</span>
                    <div class="w-9 h-9 rounded-lg bg-slate-800 border border-slate-700 text-emerald-400 flex items-center justify-center shrink-0">
                        <x-icon name="cash" class="w-4 h-4" />
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-100">Alur Kas Tunai Tanpa Hambatan</h2>
                        <p class="text-xs text-slate-400 mt-0.5 leading-relaxed">
                            Kalkulator kembalian otomatis, preset nominal uang tunai, dan perhitungan denda karcis hilang di gerbang keluar.
                        </p>
                    </div>
                </div>

                <div class="py-4 flex items-start gap-4">
                    <span class="font-mono text-xs font-bold text-blue-400 pt-0.5 tabular-nums">03</span>
                    <div class="w-9 h-9 rounded-lg bg-slate-800 border border-slate-700 text-blue-400 flex items-center justify-center shrink-0">
                        <x-icon name="chart" class="w-4 h-4" />
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-100">Rekap Shift &amp; Laporan Pemilik</h2>
                        <p class="text-xs text-slate-400 mt-0.5 leading-relaxed">
                            Ringkasan pendapatan harian, log aktivitas sistem, serta ekspor ledger transaksi CSV yang rapi.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Left Footer with Live WIB Time --}}
        <div class="relative z-10 pt-6 border-t border-slate-800 flex items-center justify-between text-xs text-slate-400">
            <span>&copy; {{ date('Y') }} PARKEER Operasional</span>
            <div
                x-data="{
                    nowWib: '--:--:-- WIB',
                    tick() {
                        const t = new Intl.DateTimeFormat('id-ID', {
                            timeZone: 'Asia/Jakarta',
                            hour: '2-digit',
                            minute: '2-digit',
                            second: '2-digit',
                            hour12: false
                        }).format(new Date()).replace(/\./g, ':');
                        this.nowWib = t + ' WIB';
                    }
                }"
                x-init="tick(); setInterval(() => tick(), 1000)"
                class="inline-flex items-center gap-1.5 font-mono tabular-nums text-slate-300"
            >
                <x-icon name="clock" class="w-3.5 h-3.5 text-blue-400" />
                <span x-text="nowWib"></span>
            </div>
        </div>
    </section>

    {{-- Right Panel: Login Form --}}
    <main class="lg:col-span-5 flex flex-col justify-between px-6 py-8 sm:px-10 lg:px-12 bg-white dark:bg-[#0B1120]">
        {{-- Top Bar (Mobile Logo + Theme Toggle) --}}
        <div class="flex items-center justify-between">
            <div class="lg:hidden">
                <x-brand-logo size="sm" :showTagline="true" />
            </div>
            <div class="hidden lg:block"></div>

            <button
                type="button"
                x-data
                @click="$store.theme.toggle()"
                :aria-label="$store.theme.isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'"
                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-slate-200 bg-slate-50 text-xs font-semibold text-slate-700 hover:bg-slate-100 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800"
            >
                <span x-show="!$store.theme.isDark" class="inline-flex items-center gap-1.5">
                    <x-icon name="moon" class="w-4 h-4" />
                    <span>Mode Gelap</span>
                </span>
                <span x-show="$store.theme.isDark" x-cloak class="inline-flex items-center gap-1.5">
                    <x-icon name="sun" class="w-4 h-4 text-amber-400" />
                    <span>Mode Terang</span>
                </span>
            </button>
        </div>

        {{-- Centered Form Container --}}
        <div
            x-data="{
                username: @js(old('username', '')),
                password: '',
                showPassword: false,
                demoOpen: false,
                fillDemo(user, pass) {
                    this.username = user;
                    this.password = pass;
                    this.$nextTick(() => {
                        this.$refs.submitBtn.focus();
                    });
                }
            }"
            class="w-full max-w-md mx-auto my-auto py-8"
        >
            <div class="mb-7">
                <p class="font-mono text-xs font-semibold uppercase tracking-wider text-blue-700 dark:text-blue-400">
                    Autentikasi Pengguna
                </p>
                <h2 class="mt-1.5 text-2xl font-extrabold tracking-tight text-slate-900 dark:text-slate-50">
                    Masuk ke Sistem
                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                    Gunakan akun petugas, administrator, atau pemilik untuk melanjutkan.
                </p>
            </div>

            {{-- Status / Error Banners --}}
            @if (session('success'))
                <div role="status" class="mb-5 flex items-start gap-3 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm dark:bg-emerald-950/60 dark:border-emerald-800 dark:text-emerald-200">
                    <x-icon name="check" class="w-5 h-5 shrink-0 mt-0.5 text-emerald-600 dark:text-emerald-400" />
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('loginError') || session('error'))
                <div role="alert" class="mb-5 flex items-start gap-3 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm dark:bg-rose-950/60 dark:border-rose-800 dark:text-rose-200">
                    <x-icon name="alert" class="w-5 h-5 shrink-0 mt-0.5 text-rose-600 dark:text-rose-400" />
                    <span>{{ session('loginError') ?? session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="mb-5 flex items-start gap-3 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm dark:bg-rose-950/60 dark:border-rose-800 dark:text-rose-200">
                    <x-icon name="alert" class="w-5 h-5 shrink-0 mt-0.5 text-rose-600 dark:text-rose-400" />
                    <div>
                        <p class="font-semibold">Periksa kembali data masuk Anda.</p>
                        <ul class="mt-1 list-disc list-inside text-xs space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="username" class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                        Username
                    </label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        x-model="username"
                        value="{{ old('username') }}"
                        placeholder="Contoh: petugas_agung"
                        autocomplete="username"
                        required
                        autofocus
                        class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white text-slate-900 placeholder:text-slate-400 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-blue-600/25 focus:border-blue-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-50 dark:placeholder:text-slate-500 dark:focus:border-blue-500"
                    >
                    @error('username')
                        <p class="mt-1.5 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <input
                            :type="showPassword ? 'text' : 'password'"
                            id="password"
                            name="password"
                            x-model="password"
                            placeholder="Masukkan kata sandi"
                            autocomplete="current-password"
                            required
                            class="w-full pl-3.5 pr-11 py-2.5 rounded-lg border border-slate-300 bg-white text-slate-900 placeholder:text-slate-400 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-blue-600/25 focus:border-blue-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-50 dark:placeholder:text-slate-500 dark:focus:border-blue-500"
                        >
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                            class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200"
                        >
                            <span x-show="!showPassword">
                                <x-icon name="eye" class="w-4 h-4" />
                            </span>
                            <span x-show="showPassword" x-cloak>
                                <x-icon name="eye-off" class="w-4 h-4" />
                            </span>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    x-ref="submitBtn"
                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold shadow-xs focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2 dark:bg-blue-600 dark:hover:bg-blue-500 dark:focus:ring-offset-slate-950 cursor-pointer"
                >
                    <x-icon name="arrow-in" class="w-4 h-4" />
                    <span>Masuk ke Sistem</span>
                </button>
            </form>

            {{-- Subtle Collapsible Demo Accounts Helper --}}
            <div class="mt-7 pt-5 border-t border-slate-200 dark:border-slate-800">
                <button
                    type="button"
                    @click="demoOpen = !demoOpen"
                    :aria-expanded="demoOpen.toString()"
                    class="w-full flex items-center justify-between text-xs font-semibold text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-slate-200 py-1 cursor-pointer"
                >
                    <span class="inline-flex items-center gap-1.5">
                        <x-icon name="shield" class="w-4 h-4 text-blue-700 dark:text-blue-400" />
                        <span>Akun Demo (Isi Otomatis 1-Klik)</span>
                    </span>
                    <span class="font-mono text-[11px] text-slate-500 dark:text-slate-400" x-text="demoOpen ? 'Tutup' : 'Buka'"></span>
                </button>

                <div
                    x-show="demoOpen"
                    x-cloak
                    x-transition:enter="transition ease-out duration-150"
                    x-transition:enter-start="opacity-0 -translate-y-1"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="mt-3 space-y-2"
                >
                    <button
                        type="button"
                        @click="fillDemo('admin_steven', '12345')"
                        class="w-full flex items-center justify-between px-3 py-2 rounded-lg border border-slate-200 bg-slate-50 hover:bg-blue-50 hover:border-blue-200 text-left dark:border-slate-800 dark:bg-slate-900 dark:hover:bg-blue-950/40 dark:hover:border-blue-800 cursor-pointer"
                    >
                        <div>
                            <p class="font-mono text-xs font-bold text-slate-900 dark:text-slate-100">admin_steven</p>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400">Administrator — Kelola tarif, zona, user, log</p>
                        </div>
                        <x-badge variant="primary" size="sm">Admin</x-badge>
                    </button>

                    <button
                        type="button"
                        @click="fillDemo('petugas_agung', '12345')"
                        class="w-full flex items-center justify-between px-3 py-2 rounded-lg border border-slate-200 bg-slate-50 hover:bg-blue-50 hover:border-blue-200 text-left dark:border-slate-800 dark:bg-slate-900 dark:hover:bg-blue-950/40 dark:hover:border-blue-800 cursor-pointer"
                    >
                        <div>
                            <p class="font-mono text-xs font-bold text-slate-900 dark:text-slate-100">petugas_agung</p>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400">Petugas Pos — Gerbang masuk, karcis, POS tunai</p>
                        </div>
                        <x-badge variant="neutral" size="sm">Petugas</x-badge>
                    </button>

                    <button
                        type="button"
                        @click="fillDemo('owner_andi', '12345')"
                        class="w-full flex items-center justify-between px-3 py-2 rounded-lg border border-slate-200 bg-slate-50 hover:bg-blue-50 hover:border-blue-200 text-left dark:border-slate-800 dark:bg-slate-900 dark:hover:bg-blue-950/40 dark:hover:border-blue-800 cursor-pointer"
                    >
                        <div>
                            <p class="font-mono text-xs font-bold text-slate-900 dark:text-slate-100">owner_andi</p>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400">Pemilik — Laporan keuangan &amp; ekspor CSV</p>
                        </div>
                        <x-badge variant="success" size="sm">Pemilik</x-badge>
                    </button>

                    <p class="text-[11px] text-slate-500 dark:text-slate-400 pt-1">
                        Kata sandi seluruh akun demo: <span class="font-mono font-semibold text-slate-700 dark:text-slate-200">12345</span>
                    </p>
                </div>
            </div>
        </div>

        {{-- Right Panel Footer --}}
        <div class="text-center lg:text-left text-xs text-slate-500 dark:text-slate-400">
            <span class="lg:hidden">&copy; {{ date('Y') }} PARKEER &middot; </span>Sistem Manajemen Parkir Tunai
        </div>
    </main>
</div>
@endsection

@push('scripts')
<script>
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
</script>
@endpush

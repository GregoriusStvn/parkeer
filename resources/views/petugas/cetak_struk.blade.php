@extends('layouts.app')

@section('title', 'Struk Pembayaran #' . $transaksi->kode_tiket)
@section('page_title', 'Struk Pembayaran Tunai')
@section('page_subtitle', 'Pratinjau struk thermal 80mm untuk transaksi keluar lunas')

@section('header_actions')
    <button
        type="button"
        onclick="window.print()"
        class="tactile-btn inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold bg-blue-700 text-white hover:bg-blue-800 cursor-pointer"
    >
        <x-icon name="printer" class="w-4 h-4" />
        <span>Cetak Struk</span>
    </button>
    <a
        href="{{ route('petugas.keluar') }}"
        class="tactile-btn inline-flex items-center gap-2 px-3.5 py-2 rounded-lg text-sm font-semibold bg-emerald-600 text-white hover:bg-emerald-700"
    >
        <x-icon name="cash" class="w-4 h-4" />
        <span>Transaksi Keluar Lain</span>
    </a>
@endsection

@section('content')
    @php
        $tarifSnapshot = (int) ($transaksi->tarif_per_jam_snapshot ?: ($transaksi->tarif?->tarif_per_jam ?? 0));
        $petugasNama = $transaksi->petugasKeluar?->nama_lengkap
            ?? $transaksi->petugasMasuk?->nama_lengkap
            ?? auth()->user()?->nama_lengkap
            ?? '-';
    @endphp

    <div class="max-w-xl mx-auto space-y-6">
        {{-- 80mm Thermal Cash Receipt --}}
        <article class="thermal-sheet thermal-page mx-auto w-full max-w-[340px] rounded-2xl border border-slate-200 bg-white text-slate-900 p-6 shadow-sm">
            {{-- Location Header --}}
            <div class="text-center space-y-1">
                <p class="text-base font-extrabold tracking-tight uppercase text-slate-900">
                    {{ $setting->nama_lokasi ?? 'PARKEER' }}
                </p>
                <p class="text-xs text-slate-600 leading-relaxed">
                    {{ $setting->alamat_lokasi ?? '-' }}
                </p>
                @if (!empty($setting->telepon_lokasi))
                    <p class="font-mono text-[11px] tabular-nums text-slate-500">
                        Telp: {{ $setting->telepon_lokasi }}
                    </p>
                @endif
            </div>

            <div class="my-4 border-t border-dashed border-slate-400"></div>

            {{-- Status Banner --}}
            <div class="text-center">
                <span class="inline-block px-3 py-1 border-2 border-slate-900 text-xs font-extrabold uppercase tracking-widest text-slate-900">
                    LUNAS — TUNAI
                </span>
            </div>

            {{-- Vehicle & Timing Info --}}
            <dl class="mt-4 space-y-1.5 text-xs">
                <div class="flex items-center justify-between gap-2">
                    <dt class="text-slate-500">Kode Tiket</dt>
                    <dd class="font-mono font-bold tabular-nums text-slate-900">{{ $transaksi->kode_tiket }}</dd>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <dt class="text-slate-500">Plat Nomor</dt>
                    <dd class="font-mono font-extrabold uppercase tracking-wider tabular-nums text-slate-900">
                        {{ strtoupper($transaksi->kendaraan?->plat_nomor ?? '-') }}
                    </dd>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <dt class="text-slate-500">Jenis / Zona</dt>
                    <dd class="font-semibold text-slate-900">
                        {{ $transaksi->tarif?->nama_jenis ?? '-' }}
                        @if ($transaksi->area?->kode_area)
                            <span class="font-mono">({{ $transaksi->area->kode_area }})</span>
                        @endif
                    </dd>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <dt class="text-slate-500">Masuk</dt>
                    <dd class="font-mono tabular-nums text-slate-900">
                        {{ $transaksi->waktu_masuk?->format('d/m/Y H:i') }} WIB
                    </dd>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <dt class="text-slate-500">Keluar</dt>
                    <dd class="font-mono tabular-nums text-slate-900">
                        {{ $transaksi->waktu_keluar?->format('d/m/Y H:i') }} WIB
                    </dd>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <dt class="text-slate-500">Durasi</dt>
                    <dd class="font-mono font-semibold tabular-nums text-slate-900">
                        {{ $transaksi->durasi_jam ?? 1 }} jam ({{ $transaksi->durasi_menit ?? 0 }} mnt)
                    </dd>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <dt class="text-slate-500">Tarif / Jam</dt>
                    <dd class="font-mono tabular-nums text-slate-900">
                        Rp {{ number_format($tarifSnapshot, 0, ',', '.') }}
                    </dd>
                </div>
            </dl>

            <div class="my-4 border-t border-dashed border-slate-400"></div>

            {{-- Fee & Cash Payment Breakdown --}}
            <dl class="space-y-1.5 text-xs">
                <div class="flex items-center justify-between gap-2">
                    <dt class="text-slate-600">Biaya Parkir</dt>
                    <dd class="font-mono font-semibold tabular-nums text-slate-900">
                        Rp {{ number_format($transaksi->biaya_parkir ?? 0, 0, ',', '.') }}
                    </dd>
                </div>

                @if ($transaksi->karcis_hilang || ($transaksi->denda_karcis_hilang ?? 0) > 0)
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-slate-600">Denda Karcis Hilang</dt>
                        <dd class="font-mono font-semibold tabular-nums text-slate-900">
                            Rp {{ number_format($transaksi->denda_karcis_hilang ?? 0, 0, ',', '.') }}
                        </dd>
                    </div>
                @endif

                <div class="pt-2 border-t border-slate-300 flex items-center justify-between gap-2 text-sm">
                    <dt class="font-extrabold uppercase text-slate-900">Total Tunai</dt>
                    <dd class="font-mono font-extrabold tabular-nums text-slate-900">
                        Rp {{ number_format($transaksi->biaya_total ?? 0, 0, ',', '.') }}
                    </dd>
                </div>

                <div class="flex items-center justify-between gap-2">
                    <dt class="text-slate-600">Uang Diterima</dt>
                    <dd class="font-mono font-semibold tabular-nums text-slate-900">
                        Rp {{ number_format($transaksi->uang_diterima ?? 0, 0, ',', '.') }}
                    </dd>
                </div>

                <div class="flex items-center justify-between gap-2">
                    <dt class="font-bold text-slate-900">Kembalian</dt>
                    <dd class="font-mono font-bold tabular-nums text-slate-900">
                        Rp {{ number_format($transaksi->kembalian ?? 0, 0, ',', '.') }}
                    </dd>
                </div>
            </dl>

            <div class="my-4 border-t border-dashed border-slate-400"></div>

            <div class="text-[11px] text-slate-600 space-y-1 text-center">
                <p>Petugas: <span class="font-semibold text-slate-900">{{ $petugasNama }}</span></p>
                <p class="font-semibold text-slate-900">Terima kasih atas kunjungan Anda.</p>
                @if (!empty($setting->catatan_karcis))
                    <p class="text-slate-500 leading-relaxed">{{ $setting->catatan_karcis }}</p>
                @endif
            </div>
        </article>

        {{-- Screen-only Action Buttons --}}
        <div class="no-print flex flex-wrap items-center justify-center gap-3">
            <button
                type="button"
                onclick="window.print()"
                class="tactile-btn inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold bg-blue-700 text-white hover:bg-blue-800 cursor-pointer shadow-xs"
            >
                <x-icon name="printer" class="w-4 h-4" />
                <span>Cetak Struk</span>
            </button>
            <a
                href="{{ route('petugas.keluar') }}"
                class="tactile-btn inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold bg-emerald-600 text-white hover:bg-emerald-700"
            >
                <x-icon name="cash" class="w-4 h-4" />
                <span>Transaksi Keluar Lain</span>
            </a>
            <a
                href="{{ route('petugas.dashboard') }}"
                class="tactile-btn inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold border border-slate-200 bg-white text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
            >
                <x-icon name="chevron-left" class="w-4 h-4" />
                <span>Kembali ke Pos</span>
            </a>
        </div>
    </div>
@endsection

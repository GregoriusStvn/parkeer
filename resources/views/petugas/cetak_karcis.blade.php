@extends('layouts.app')

@section('title', 'Cetak Karcis #' . $transaksi->kode_tiket)
@section('page_title', 'Karcis Masuk Parkir')
@section('page_subtitle', 'Pratinjau tiket thermal 80mm untuk kendaraan masuk')

@section('header_actions')
    <button
        type="button"
        onclick="window.print()"
        class="tactile-btn inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold bg-blue-700 text-white hover:bg-blue-800 cursor-pointer"
    >
        <x-icon name="printer" class="w-4 h-4" />
        <span>Cetak Karcis</span>
    </button>
    <a
        href="{{ route('petugas.masuk') }}"
        class="tactile-btn inline-flex items-center gap-2 px-3.5 py-2 rounded-lg text-sm font-semibold border border-slate-200 bg-white text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
    >
        <x-icon name="plus" class="w-4 h-4" />
        <span>Catat Masuk Lagi</span>
    </a>
@endsection

@section('content')
    <div class="max-w-xl mx-auto space-y-6">
        {{-- 80mm Thermal Ticket Preview & Print Sheet --}}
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

            <div class="text-center">
                <span class="inline-block px-2.5 py-0.5 border border-slate-900 text-[11px] font-bold uppercase tracking-widest">
                    Karcis Masuk Parkir
                </span>
            </div>

            {{-- Ticket Details --}}
            <dl class="mt-4 space-y-1.5 text-xs">
                <div class="flex items-center justify-between gap-2">
                    <dt class="text-slate-500">Kode Tiket</dt>
                    <dd class="font-mono font-bold tabular-nums text-slate-900">{{ $transaksi->kode_tiket }}</dd>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <dt class="text-slate-500">Waktu Masuk</dt>
                    <dd class="font-mono font-semibold tabular-nums text-slate-900">
                        {{ $transaksi->waktu_masuk?->format('d/m/Y H:i:s') }} WIB
                    </dd>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <dt class="text-slate-500">Jenis</dt>
                    <dd class="font-semibold text-slate-900">{{ $transaksi->tarif?->nama_jenis ?? '-' }}</dd>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <dt class="text-slate-500">Zona Parkir</dt>
                    <dd class="font-semibold text-slate-900">
                        {{ $transaksi->area?->nama_area ?? '-' }}
                        @if ($transaksi->area?->kode_area)
                            <span class="font-mono">({{ $transaksi->area->kode_area }})</span>
                        @endif
                    </dd>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <dt class="text-slate-500">Tarif / Jam</dt>
                    <dd class="font-mono font-semibold tabular-nums text-slate-900">
                        Rp {{ number_format($transaksi->tarif_per_jam_snapshot ?: ($transaksi->tarif?->tarif_per_jam ?? 0), 0, ',', '.') }}
                    </dd>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <dt class="text-slate-500">Petugas</dt>
                    <dd class="font-medium text-slate-900">
                        {{ $transaksi->petugasMasuk?->nama_lengkap ?? auth()->user()?->nama_lengkap ?? '-' }}
                    </dd>
                </div>
            </dl>

            {{-- License Plate Box --}}
            <div class="my-4 border-2 border-slate-900 rounded-lg py-2.5 px-3 text-center">
                <p class="text-[10px] font-semibold uppercase tracking-widest text-slate-500">Nomor Plat</p>
                <p class="mt-0.5 font-mono text-2xl font-extrabold uppercase tracking-wider tabular-nums text-slate-900">
                    {{ strtoupper($transaksi->kendaraan?->plat_nomor ?? '-') }}
                </p>
            </div>

            {{-- SVG Barcode rendered via window.renderBarcodeSvg --}}
            <div class="my-4 text-center space-y-1.5">
                <div
                    id="ticket-barcode"
                    data-code="{{ $transaksi->kode_tiket }}"
                    class="w-full px-1"
                ></div>
                <p class="font-mono text-[11px] font-semibold tracking-widest tabular-nums text-slate-700">
                    {{ $transaksi->kode_tiket }}
                </p>
            </div>

            <div class="my-4 border-t border-dashed border-slate-400"></div>

            {{-- Lost Ticket Fine Notice --}}
            <div class="text-[11px] text-slate-600 space-y-1 leading-relaxed text-center">
                <p class="font-bold uppercase text-slate-900">Perhatian</p>
                <p>Simpan karcis ini selama parkir. Pembayaran dilakukan secara tunai saat keluar.</p>
                <p class="font-semibold text-slate-900">
                    Denda karcis hilang:
                    <span class="font-mono tabular-nums">Rp {{ number_format($setting->denda_karcis_hilang ?? 20000, 0, ',', '.') }}</span>
                </p>
                @if (!empty($setting->catatan_karcis))
                    <p class="text-slate-500">{{ $setting->catatan_karcis }}</p>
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
                <span>Cetak Karcis</span>
            </button>
            <a
                href="{{ route('petugas.masuk') }}"
                class="tactile-btn inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold bg-emerald-600 text-white hover:bg-emerald-700"
            >
                <x-icon name="plus" class="w-4 h-4" />
                <span>Catat Masuk Lagi</span>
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

@push('scripts')
    <script>
        (function () {
            function mountBarcode() {
                var el = document.getElementById('ticket-barcode');
                if (!el || typeof window.renderBarcodeSvg !== 'function') {
                    return;
                }
                var code = el.getAttribute('data-code') || '';
                el.innerHTML = window.renderBarcodeSvg(code, {
                    height: 52,
                    narrow: 2,
                    wide: 5,
                    color: '#0F172A'
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', mountBarcode);
            } else {
                mountBarcode();
            }
            window.addEventListener('load', mountBarcode);
        })();
    </script>
@endpush

@extends('layouts.app')

@section('title', 'Ubah Pengguna')
@section('page_title', 'Ubah Data Pengguna')
@section('page_subtitle', 'Perbarui informasi akun, peran, atau kata sandi pengguna')

@section('header_actions')
    <a
        href="{{ route('user.index') }}"
        class="tactile-btn inline-flex items-center gap-2 px-3.5 py-2 rounded-lg text-sm font-semibold border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
    >
        <x-icon name="chevron-left" class="w-4 h-4" />
        <span>Kembali ke Daftar</span>
    </a>
@endsection

@section('content')
    @php
        $isSelf = auth()->id() === $user->id;
    @endphp

    <div class="max-w-2xl">
        <form
            action="{{ route('user.update', $user) }}"
            method="POST"
            class="bg-white border border-slate-200 rounded-xl p-6 sm:p-7 space-y-6 dark:bg-slate-900 dark:border-slate-800"
        >
            @csrf
            @method('PUT')

            <div class="flex items-center justify-between gap-3 pb-4 border-b border-slate-200 dark:border-slate-800">
                <div>
                    <p class="text-sm font-bold text-slate-900 dark:text-slate-100">{{ $user->nama_lengkap }}</p>
                    <p class="text-xs font-mono text-slate-500 dark:text-slate-400">{{ '@' . $user->username }}</p>
                </div>
                <x-badge :variant="$user->status_aktif ? 'success' : 'danger'" size="sm" :dot="true">
                    {{ $user->status_aktif ? 'Aktif' : 'Nonaktif' }}
                </x-badge>
            </div>

            <div class="space-y-5">
                {{-- Nama Lengkap --}}
                <div>
                    <label for="nama_lengkap" class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1.5">
                        Nama Lengkap <span class="text-rose-600">*</span>
                    </label>
                    <input
                        id="nama_lengkap"
                        name="nama_lengkap"
                        type="text"
                        value="{{ old('nama_lengkap', $user->nama_lengkap) }}"
                        required
                        maxlength="100"
                        class="w-full px-3.5 py-2.5 text-sm rounded-lg border bg-white text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 dark:bg-slate-950 dark:text-slate-100 dark:placeholder-slate-500 dark:focus:border-blue-500 {{ $errors->has('nama_lengkap') ? 'border-rose-500 dark:border-rose-500' : 'border-slate-200 dark:border-slate-700' }}"
                    >
                    @error('nama_lengkap')
                        <p class="mt-1.5 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Username --}}
                <div>
                    <label for="username" class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1.5">
                        Username <span class="text-rose-600">*</span>
                    </label>
                    <input
                        id="username"
                        name="username"
                        type="text"
                        value="{{ old('username', $user->username) }}"
                        required
                        maxlength="50"
                        autocomplete="off"
                        class="w-full px-3.5 py-2.5 text-sm font-mono rounded-lg border bg-white text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 dark:bg-slate-950 dark:text-slate-100 dark:placeholder-slate-500 dark:focus:border-blue-500 {{ $errors->has('username') ? 'border-rose-500 dark:border-rose-500' : 'border-slate-200 dark:border-slate-700' }}"
                    >
                    @error('username')
                        <p class="mt-1.5 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password (Opsional) --}}
                <div x-data="{ showPassword: false }">
                    <label for="password" class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1.5">
                        Kata Sandi Baru <span class="text-xs font-normal text-slate-500 dark:text-slate-400">(opsional)</span>
                    </label>
                    <div class="relative">
                        <input
                            id="password"
                            name="password"
                            :type="showPassword ? 'text' : 'password'"
                            minlength="5"
                            maxlength="100"
                            autocomplete="new-password"
                            placeholder="Kosongkan jika tidak ingin mengubah kata sandi"
                            class="w-full pl-3.5 pr-11 py-2.5 text-sm font-mono rounded-lg border bg-white text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 dark:bg-slate-950 dark:text-slate-100 dark:placeholder-slate-500 dark:focus:border-blue-500 {{ $errors->has('password') ? 'border-rose-500 dark:border-rose-500' : 'border-slate-200 dark:border-slate-700' }}"
                        >
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                            class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-slate-700 dark:hover:text-slate-200"
                        >
                            <span x-show="!showPassword"><x-icon name="eye" class="w-4 h-4" /></span>
                            <span x-show="showPassword" x-cloak><x-icon name="eye-off" class="w-4 h-4" /></span>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Role --}}
                <div>
                    <label for="role" class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1.5">
                        Peran Pengguna <span class="text-rose-600">*</span>
                    </label>
                    <select
                        id="role"
                        name="role"
                        required
                        class="w-full px-3.5 py-2.5 text-sm rounded-lg border bg-white text-slate-900 focus:outline-none focus:border-blue-600 dark:bg-slate-950 dark:text-slate-100 dark:focus:border-blue-500 {{ $errors->has('role') ? 'border-rose-500 dark:border-rose-500' : 'border-slate-200 dark:border-slate-700' }}"
                    >
                        <option value="petugas" @selected(old('role', $user->role) === 'petugas')>Petugas Pos — Gerbang masuk, keluar & cetak karcis</option>
                        <option value="admin" @selected(old('role', $user->role) === 'admin')>Administrator — Pengaturan tarif, zona, user & log</option>
                        <option value="owner" @selected(old('role', $user->role) === 'owner')>Owner / Pemilik — Laporan keuangan & ekspor CSV</option>
                    </select>
                    @error('role')
                        <p class="mt-1.5 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status Aktif --}}
                <div class="pt-1">
                    @if ($isSelf)
                        <input type="hidden" name="status_aktif" value="1">
                        <div class="flex items-start gap-3 p-3.5 rounded-lg border border-blue-200 bg-blue-50/70 dark:border-blue-900 dark:bg-blue-950/40">
                            <x-icon name="shield" class="w-5 h-5 text-blue-700 dark:text-blue-400 mt-0.5" />
                            <div>
                                <span class="block text-sm font-semibold text-slate-900 dark:text-slate-100">
                                    Akun Sedang Digunakan (Aktif)
                                </span>
                                <span class="block text-xs text-slate-600 dark:text-slate-400 mt-0.5">
                                    Status aktif akun Anda sendiri terkunci agar sesi tidak terputus.
                                </span>
                            </div>
                        </div>
                    @else
                        <input type="hidden" name="status_aktif" value="0">
                        <label class="flex items-start gap-3 p-3.5 rounded-lg border border-slate-200 bg-slate-50/80 cursor-pointer dark:border-slate-800 dark:bg-slate-950/60">
                            <input
                                type="checkbox"
                                name="status_aktif"
                                value="1"
                                @checked(old('status_aktif', $user->status_aktif ? '1' : '0') == '1')
                                class="mt-0.5 h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-600 dark:border-slate-700 dark:bg-slate-900"
                            >
                            <div>
                                <span class="block text-sm font-semibold text-slate-900 dark:text-slate-100">
                                    Status Akun Aktif
                                </span>
                                <span class="block text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                    Nonaktifkan untuk memblokir akses masuk tanpa menghapus riwayat transaksi.
                                </span>
                            </div>
                        </label>
                    @endif
                    @error('status_aktif')
                        <p class="mt-1.5 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="pt-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end gap-3">
                <a
                    href="{{ route('user.index') }}"
                    class="px-4 py-2.5 rounded-lg text-sm font-semibold border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                >
                    Batal
                </a>
                <button
                    type="submit"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg text-sm font-semibold bg-blue-700 text-white hover:bg-blue-800 dark:bg-blue-600 dark:hover:bg-blue-500"
                >
                    <x-icon name="check" class="w-4 h-4" />
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
@endsection

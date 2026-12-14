@extends('layouts.app')

@section('title', 'Tambah Pengguna')
@section('page_title', 'Tambah Pengguna Baru')
@section('page_subtitle', 'Daftarkan akun administrator, petugas pos, atau pemilik')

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
    <div class="max-w-2xl">
        <form
            action="{{ route('user.store') }}"
            method="POST"
            class="bg-white border border-slate-200 rounded-xl p-6 sm:p-7 space-y-6 dark:bg-slate-900 dark:border-slate-800"
        >
            @csrf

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
                        value="{{ old('nama_lengkap') }}"
                        required
                        maxlength="100"
                        placeholder="Contoh: Budi Santoso"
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
                        value="{{ old('username') }}"
                        required
                        maxlength="50"
                        autocomplete="off"
                        placeholder="Contoh: petugas_budi"
                        class="w-full px-3.5 py-2.5 text-sm font-mono rounded-lg border bg-white text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 dark:bg-slate-950 dark:text-slate-100 dark:placeholder-slate-500 dark:focus:border-blue-500 {{ $errors->has('username') ? 'border-rose-500 dark:border-rose-500' : 'border-slate-200 dark:border-slate-700' }}"
                    >
                    <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">
                        Hanya huruf, angka, tanda hubung (-), atau garis bawah (_).
                    </p>
                    @error('username')
                        <p class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div x-data="{ showPassword: false }">
                    <label for="password" class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1.5">
                        Kata Sandi <span class="text-rose-600">*</span>
                    </label>
                    <div class="relative">
                        <input
                            id="password"
                            name="password"
                            :type="showPassword ? 'text' : 'password'"
                            required
                            minlength="5"
                            maxlength="100"
                            autocomplete="new-password"
                            placeholder="Minimal 5 karakter"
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
                        <option value="petugas" @selected(old('role', 'petugas') === 'petugas')>Petugas Pos — Gerbang masuk, keluar & cetak karcis</option>
                        <option value="admin" @selected(old('role') === 'admin')>Administrator — Pengaturan tarif, zona, user & log</option>
                        <option value="owner" @selected(old('role') === 'owner')>Owner / Pemilik — Laporan keuangan & ekspor CSV</option>
                    </select>
                    @error('role')
                        <p class="mt-1.5 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status Aktif --}}
                <div class="pt-1">
                    <input type="hidden" name="status_aktif" value="0">
                    <label class="flex items-start gap-3 p-3.5 rounded-lg border border-slate-200 bg-slate-50/80 cursor-pointer dark:border-slate-800 dark:bg-slate-950/60">
                        <input
                            type="checkbox"
                            name="status_aktif"
                            value="1"
                            @checked(old('status_aktif', '1') == '1')
                            class="mt-0.5 h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-600 dark:border-slate-700 dark:bg-slate-900"
                        >
                        <div>
                            <span class="block text-sm font-semibold text-slate-900 dark:text-slate-100">
                                Aktifkan akun segera
                            </span>
                            <span class="block text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                Akun aktif dapat langsung masuk ke sistem sesuai perannya.
                            </span>
                        </div>
                    </label>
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
                    <span>Simpan Pengguna</span>
                </button>
            </div>
        </form>
    </div>
@endsection

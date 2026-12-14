<?php

namespace App\Http\Controllers;

use App\Models\AreaParkir;
use App\Models\LogAktivitas;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        $todayStart = now()->copy()->startOfDay();
        $todayEnd = now()->copy()->endOfDay();
        $yesterdayStart = now()->copy()->subDay()->startOfDay();
        $yesterdayEnd = now()->copy()->subDay()->endOfDay();

        $pendapatanHariIni = (int) Transaksi::where('status', 'keluar')
            ->whereBetween('waktu_keluar', [$todayStart, $todayEnd])
            ->sum('biaya_total');

        $pendapatanKemarin = (int) Transaksi::where('status', 'keluar')
            ->whereBetween('waktu_keluar', [$yesterdayStart, $yesterdayEnd])
            ->sum('biaya_total');

        $transaksiHariIni = (int) Transaksi::where('status', 'keluar')
            ->whereBetween('waktu_keluar', [$todayStart, $todayEnd])
            ->count();

        $kendaraanAktif = (int) Transaksi::where('status', 'masuk')->count();

        $areas = AreaParkir::with('tarif')->orderBy('kode_area')->get();
        $totalKapasitas = (int) $areas->sum('kapasitas');
        $totalTerisi = (int) $areas->sum('terisi');
        $okupansiPersen = $totalKapasitas > 0
            ? (int) round(($totalTerisi / $totalKapasitas) * 100)
            : 0;

        $totalPetugasAktif = (int) User::where('role', 'petugas')
            ->where('status_aktif', true)
            ->count();

        $stats = [
            'pendapatan_hari_ini' => $pendapatanHariIni,
            'pendapatan_kemarin' => $pendapatanKemarin,
            'transaksi_hari_ini' => $transaksiHariIni,
            'kendaraan_aktif' => $kendaraanAktif,
            'total_kapasitas' => $totalKapasitas,
            'total_terisi' => $totalTerisi,
            'okupansi_persen' => $okupansiPersen,
            'total_petugas_aktif' => $totalPetugasAktif,
        ];

        $chartStart = now()->copy()->subDays(6)->startOfDay();
        $recentCompleted = Transaksi::where('status', 'keluar')
            ->whereBetween('waktu_keluar', [$chartStart, $todayEnd])
            ->get(['waktu_keluar', 'biaya_total']);

        $groupedByDate = $recentCompleted->groupBy(
            fn (Transaksi $t) => $t->waktu_keluar?->format('Y-m-d')
        );

        $chartLabels = [];
        $chartRevenue = [];
        $chartVolume = [];

        for ($i = 6; $i >= 0; $i--) {
            $day = now()->copy()->subDays($i);
            $key = $day->format('Y-m-d');
            $bucket = $groupedByDate->get($key, collect());

            $chartLabels[] = $day->translatedFormat('d M');
            $chartRevenue[] = (int) $bucket->sum('biaya_total');
            $chartVolume[] = (int) $bucket->count();
        }

        $recentLogs = LogAktivitas::with('user')
            ->orderByDesc('waktu_aktivitas')
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        $activeVehicles = Transaksi::with(['kendaraan', 'tarif', 'area', 'petugasMasuk'])
            ->where('status', 'masuk')
            ->orderByDesc('waktu_masuk')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'areas',
            'chartLabels',
            'chartRevenue',
            'chartVolume',
            'recentLogs',
            'activeVehicles'
        ));
    }

    public function userIndex(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $role = $request->query('role');

        $query = User::query();

        if ($search !== '') {
            $like = '%' . mb_strtolower($search) . '%';
            $query->where(function ($q) use ($like) {
                $q->whereRaw('LOWER(nama_lengkap) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(username) LIKE ?', [$like]);
            });
        }

        if (in_array($role, ['admin', 'petugas', 'owner'], true)) {
            $query->where('role', $role);
        }

        $users = $query
            ->orderByRaw("CASE role WHEN 'admin' THEN 1 WHEN 'petugas' THEN 2 WHEN 'owner' THEN 3 ELSE 4 END")
            ->orderBy('nama_lengkap')
            ->paginate(15)
            ->withQueryString();

        $countsRaw = User::select('role', DB::raw('COUNT(*) as total'))
            ->groupBy('role')
            ->pluck('total', 'role');

        $roleCounts = [
            'all' => (int) $countsRaw->sum(),
            'admin' => (int) ($countsRaw['admin'] ?? 0),
            'petugas' => (int) ($countsRaw['petugas'] ?? 0),
            'owner' => (int) ($countsRaw['owner'] ?? 0),
        ];

        return view('admin.user.index', compact('users', 'roleCounts'));
    }

    public function create(): View
    {
        return view('admin.user.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'password' => ['required', 'string', 'min:5', 'max:100'],
            'role' => ['required', Rule::in(['admin', 'petugas', 'owner'])],
            'status_aktif' => ['nullable', 'boolean'],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'username.unique' => 'Username sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 5 karakter.',
            'role.required' => 'Peran pengguna wajib dipilih.',
        ]);

        $user = User::create([
            'nama_lengkap' => trim($validated['nama_lengkap']),
            'username' => trim($validated['username']),
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'status_aktif' => $request->has('status_aktif') ? $request->boolean('status_aktif') : true,
        ]);

        LogAktivitas::record(
            Auth::id(),
            'user',
            "Menambahkan pengguna {$user->nama_lengkap} ({$user->username} — {$user->role})",
            ['target_user_id' => $user->id, 'role' => $user->role],
            $request->ip()
        );

        return redirect()->route('user.index')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('admin.user.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:5', 'max:100'],
            'role' => ['required', Rule::in(['admin', 'petugas', 'owner'])],
            'status_aktif' => ['nullable', 'boolean'],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'username.unique' => 'Username sudah digunakan pengguna lain.',
            'password.min' => 'Password baru minimal 5 karakter.',
        ]);

        $statusAktif = $request->has('status_aktif')
            ? $request->boolean('status_aktif')
            : ($user->id === Auth::id() ? true : false);

        if ($user->id === Auth::id() && !$statusAktif) {
            return back()->withInput()->with('error', 'Anda tidak dapat menonaktifkan akun yang sedang login.');
        }

        $payload = [
            'nama_lengkap' => trim($validated['nama_lengkap']),
            'username' => trim($validated['username']),
            'role' => $validated['role'],
            'status_aktif' => $statusAktif,
        ];

        if (!empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $user->update($payload);

        LogAktivitas::record(
            Auth::id(),
            'user',
            "Memperbarui data pengguna {$user->nama_lengkap} ({$user->username})",
            ['target_user_id' => $user->id, 'role' => $user->role, 'status_aktif' => $user->status_aktif],
            $request->ip()
        );

        return redirect()->route('user.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }

        $user->status_aktif = !$user->status_aktif;
        $user->save();

        $label = $user->status_aktif ? 'mengaktifkan' : 'menonaktifkan';
        LogAktivitas::record(
            Auth::id(),
            'user',
            ucfirst($label) . " akun {$user->nama_lengkap} ({$user->username})",
            ['target_user_id' => $user->id, 'status_aktif' => $user->status_aktif],
            $request->ip()
        );

        return back()->with('success', "Status pengguna {$user->nama_lengkap} berhasil diperbarui.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $hasTransactions = Transaksi::where('petugas_masuk_id', $user->id)
            ->orWhere('petugas_keluar_id', $user->id)
            ->exists();

        if ($hasTransactions) {
            return back()->with('error', 'Pengguna tidak dapat dihapus karena masih terkait dengan riwayat transaksi parkir. Nonaktifkan akun sebagai gantinya.');
        }

        $nama = $user->nama_lengkap;
        $username = $user->username;
        $targetId = $user->id;

        $user->delete();

        LogAktivitas::record(
            Auth::id(),
            'user',
            "Menghapus pengguna {$nama} ({$username})",
            ['deleted_user_id' => $targetId, 'username' => $username],
            $request->ip()
        );

        return redirect()->route('user.index')->with('success', "Pengguna {$nama} berhasil dihapus.");
    }

    public function monitoringLog(Request $request): View
    {
        $query = LogAktivitas::with('user');

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->query('kategori'));
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', (int) $request->query('user_id'));
        }

        if ($request->filled('search')) {
            $like = '%' . mb_strtolower(trim((string) $request->query('search'))) . '%';
            $query->whereRaw('LOWER(aktivitas) LIKE ?', [$like]);
        }

        $logs = $query
            ->orderByDesc('waktu_aktivitas')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $users = User::orderBy('nama_lengkap')->get(['id', 'nama_lengkap', 'username', 'role']);

        return view('admin.monitoring', compact('logs', 'users'));
    }

    public function destroyLog(LogAktivitas $log): RedirectResponse
    {
        $log->delete();

        return back()->with('success', 'Log aktivitas berhasil dihapus.');
    }

    public function destroyAllLog(): RedirectResponse
    {
        LogAktivitas::query()->delete();

        return back()->with('success', 'Semua log aktivitas berhasil dibersihkan.');
    }
}

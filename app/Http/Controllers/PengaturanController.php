<?php

namespace App\Http\Controllers;

use App\Models\AreaParkir;
use App\Models\LogAktivitas;
use App\Models\ParkingSetting;
use App\Models\Tarif;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PengaturanController extends Controller
{
    public function index(): View
    {
        $setting = ParkingSetting::current();
        $tariffs = Tarif::orderBy('id')->get();
        $areas = AreaParkir::with('tarif')->orderBy('kode_area')->get();

        return view('admin.pengaturan.index', compact('setting', 'tariffs', 'areas'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lokasi' => ['required', 'string', 'max:120'],
            'alamat_lokasi' => ['required', 'string', 'max:255'],
            'telepon_lokasi' => ['nullable', 'string', 'max:30'],
            'denda_karcis_hilang' => ['required', 'integer', 'min:0', 'max:10000000'],
            'grace_period_menit' => ['required', 'integer', 'min:0', 'max:1440'],
            'catatan_karcis' => ['nullable', 'string', 'max:1000'],
            'tarif' => ['nullable', 'array'],
            'tarif.*.tarif_per_jam' => ['required', 'integer', 'min:0', 'max:10000000'],
            'tarif.*.tarif_maksimal_harian' => ['nullable', 'integer', 'min:0', 'max:50000000'],
            'area' => ['nullable', 'array'],
            'area.*.nama_area' => ['required', 'string', 'max:80'],
            'area.*.kapasitas' => ['required', 'integer', 'min:1', 'max:100000'],
        ], [
            'nama_lokasi.required' => 'Nama lokasi parkir wajib diisi.',
            'alamat_lokasi.required' => 'Alamat lokasi wajib diisi.',
            'denda_karcis_hilang.required' => 'Nominal denda karcis hilang wajib diisi.',
            'grace_period_menit.required' => 'Grace period wajib diisi.',
            'tarif.*.tarif_per_jam.required' => 'Tarif per jam wajib diisi.',
            'area.*.nama_area.required' => 'Nama zona area wajib diisi.',
            'area.*.kapasitas.required' => 'Kapasitas zona wajib diisi.',
        ]);

        DB::transaction(function () use ($validated, $request) {
            $setting = ParkingSetting::first() ?? new ParkingSetting();
            $setting->fill([
                'nama_lokasi' => trim($validated['nama_lokasi']),
                'alamat_lokasi' => trim($validated['alamat_lokasi']),
                'telepon_lokasi' => isset($validated['telepon_lokasi']) ? trim((string) $validated['telepon_lokasi']) : null,
                'denda_karcis_hilang' => (int) $validated['denda_karcis_hilang'],
                'grace_period_menit' => (int) $validated['grace_period_menit'],
                'catatan_karcis' => isset($validated['catatan_karcis']) ? trim((string) $validated['catatan_karcis']) : null,
            ]);
            $setting->save();

            foreach ($validated['tarif'] ?? [] as $tarifId => $tarifInput) {
                $tarif = Tarif::find((int) $tarifId);
                if (!$tarif) {
                    continue;
                }

                $maxHarian = isset($tarifInput['tarif_maksimal_harian']) && $tarifInput['tarif_maksimal_harian'] !== ''
                    ? (int) $tarifInput['tarif_maksimal_harian']
                    : null;

                $tarif->update([
                    'tarif_per_jam' => (int) $tarifInput['tarif_per_jam'],
                    'tarif_maksimal_harian' => $maxHarian,
                ]);
            }

            foreach ($validated['area'] ?? [] as $areaId => $areaInput) {
                $area = AreaParkir::where('id', (int) $areaId)->lockForUpdate()->first();
                if (!$area) {
                    continue;
                }

                $kapasitasBaru = (int) $areaInput['kapasitas'];
                if ($kapasitasBaru < (int) $area->terisi) {
                    throw ValidationException::withMessages([
                        "area.{$areaId}.kapasitas" => "Kapasitas {$area->nama_area} ({$kapasitasBaru}) tidak boleh kurang dari jumlah kendaraan yang sedang terparkir ({$area->terisi}).",
                    ]);
                }

                $area->update([
                    'nama_area' => trim($areaInput['nama_area']),
                    'kapasitas' => $kapasitasBaru,
                ]);
            }

            LogAktivitas::record(
                Auth::id(),
                'pengaturan',
                "Memperbarui pengaturan lokasi, tarif, dan kapasitas zona ({$setting->nama_lokasi})",
                ['lokasi' => $setting->nama_lokasi, 'denda_karcis_hilang' => $setting->denda_karcis_hilang],
                $request->ip()
            );
        });

        return back()->with('success', 'Pengaturan sistem, tarif, dan kapasitas zona berhasil diperbarui.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Services\LaporanService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request, LaporanService $laporanService): View|RedirectResponse
    {
        $hariIni = now();

        $validator = Validator::make($request->only(['periode', 'tanggal', 'bulan', 'tahun']), [
            'periode' => ['nullable', Rule::in(LaporanService::PERIODE)],
            'tanggal' => ['nullable', 'bail', 'date_format:Y-m-d', 'before_or_equal:today'],
            'bulan' => ['nullable', 'bail', 'integer', 'between:1,12'],
            'tahun' => ['nullable', 'bail', 'integer', 'between:2020,'.$hariIni->year],
        ], [
            'periode.in' => 'Periode tidak valid',
            'tanggal.date_format' => 'Format tanggal tidak valid',
            'tanggal.before_or_equal' => 'Tanggal tidak boleh melebihi hari ini',
            'bulan.integer' => 'Bulan tidak valid',
            'bulan.between' => 'Bulan tidak valid',
            'tahun.integer' => 'Tahun tidak valid',
            'tahun.between' => 'Tahun harus antara 2020 sampai '.$hariIni->year,
        ]);

        $validator->after(function ($validator) use ($request, $hariIni) {
            if ($validator->errors()->isNotEmpty() || $request->input('periode') !== 'bulan') {
                return;
            }

            $tahun = (int) ($request->input('tahun') ?: $hariIni->year);
            $bulan = (int) ($request->input('bulan') ?: $hariIni->month);

            if ($tahun === $hariIni->year && $bulan > $hariIni->month) {
                $validator->errors()->add('bulan', 'Bulan tidak boleh melebihi bulan ini');
            }
        });

        if ($validator->fails()) {
            return redirect()->route('laporan.index')->withErrors($validator);
        }

        $data = $validator->validated();
        $periode = $data['periode'] ?? 'hari';
        $tanggal = $data['tanggal'] ?? $hariIni->toDateString();
        $bulan = (int) ($data['bulan'] ?? $hariIni->month);
        $tahun = (int) ($data['tahun'] ?? $hariIni->year);

        $acuan = $periode === 'bulan'
            ? Carbon::create($tahun, $bulan, 1)
            : Carbon::createFromFormat('Y-m-d', $tanggal)->startOfDay();

        $laporan = $laporanService->laporan($periode, $acuan, 20);

        return view('laporan.index', [
            'laporan' => $laporan,
            'periode' => $periode,
            'tanggal' => $tanggal,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'namaBulan' => LaporanService::NAMA_BULAN,
            'daftarTahun' => range($hariIni->year, 2020),
        ]);
    }
}

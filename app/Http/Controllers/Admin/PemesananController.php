<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Pemesanan;
use App\Models\Penumpang;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PemesananController extends Controller
{
    public function index()
    {
        if (request()->expectsJson()) {
            return Pemesanan::query()
                ->with(['jadwal.kereta', 'jadwal.asal', 'jadwal.tujuan', 'penumpang'])
                ->latest()
                ->paginate(15);
        }

        $jadwals = Jadwal::query()->with(['kereta', 'asal', 'tujuan'])->latest()->get();

        return view('admin.pemesanan.index', compact('jadwals'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'         => ['required', 'string', 'max:255'],
            'nik'          => ['required', 'string', 'max:255'],
            'jadwal_id'    => ['required', 'integer', 'exists:jadwals,id'],
            'tanggal_pesan' => ['required', 'date'],
        ]);

        $penumpang = Penumpang::firstOrCreate(
            ['nik'  => $validated['nik']],
            ['nama' => $validated['nama']],
        );

        $pemesanan = Pemesanan::query()->create([
            'kode_booking'  => 'BK-' . strtoupper(Str::random(8)),
            'jadwal_id'     => $validated['jadwal_id'],
            'penumpang_id'  => $penumpang->id,
            'tanggal_pesan' => $validated['tanggal_pesan'],
        ]);

        return response()->json($pemesanan->load(['jadwal.kereta', 'jadwal.asal', 'jadwal.tujuan', 'penumpang']), 201);
    }

    public function show(Pemesanan $pemesanan)
    {
        return $pemesanan->load(['jadwal.kereta', 'jadwal.asal', 'jadwal.tujuan', 'penumpang']);
    }

    public function update(Request $request, Pemesanan $pemesanan)
    {
        $validated = $request->validate([
            'nama'          => ['sometimes', 'required', 'string', 'max:255'],
            'nik'           => ['sometimes', 'required', 'string', 'max:255'],
            'jadwal_id'     => ['sometimes', 'required', 'integer', 'exists:jadwals,id'],
            'tanggal_pesan' => ['sometimes', 'required', 'date'],
        ]);

        if (isset($validated['nama'], $validated['nik'])) {
            $penumpang = Penumpang::firstOrCreate(
                ['nik'  => $validated['nik']],
                ['nama' => $validated['nama']],
            );
            $pemesanan->penumpang->update(['nama' => $validated['nama']]);
            $validated['penumpang_id'] = $penumpang->id;
        }

        $pemesanan->update(collect($validated)->only(['jadwal_id', 'penumpang_id', 'tanggal_pesan'])->toArray());

        return $pemesanan->refresh()->load(['jadwal.kereta', 'jadwal.asal', 'jadwal.tujuan', 'penumpang']);
    }

    public function cetak(Pemesanan $pemesanan)
    {
        $pemesanan->load(['jadwal.kereta', 'jadwal.asal', 'jadwal.tujuan', 'penumpang']);

        return view('admin.pemesanan.tiket', compact('pemesanan'));
    }

    public function destroy(Pemesanan $pemesanan)
    {
        $pemesanan->delete();

        return response()->noContent();
    }
}

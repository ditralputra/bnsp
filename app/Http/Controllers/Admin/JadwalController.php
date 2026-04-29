<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Kereta;
use App\Models\Stasiun;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index()
    {
        if (request()->expectsJson()) {
            return Jadwal::query()
                ->with(['kereta', 'asal', 'tujuan'])
                ->latest()
                ->paginate(15);
        }

        $keretas  = Kereta::query()->orderBy('nama_kereta')->get();
        $stasiuns = Stasiun::query()->orderBy('nama_stasiun')->get();

        return view('admin.jadwal.index', compact('keretas', 'stasiuns'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kereta_id' => ['required', 'integer', 'exists:keretas,id'],
            'asal_id' => ['required', 'integer', 'exists:stasiuns,id'],
            'tujuan_id' => ['required', 'integer', 'exists:stasiuns,id'],
            'tanggal' => ['required', 'date'],
            'jam_berangkat' => ['required', 'date_format:H:i'],
            'jam_tiba' => ['required', 'date_format:H:i'],
            'harga' => ['required', 'integer'],
        ]);

        $jadwal = Jadwal::query()->create($validated);

        return response()->json($jadwal->load(['kereta', 'asal', 'tujuan']), 201);
    }

    public function show(Jadwal $jadwal)
    {
        return $jadwal->load(['kereta', 'asal', 'tujuan']);
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $validated = $request->validate([
            'kereta_id' => ['sometimes', 'required', 'integer', 'exists:keretas,id'],
            'asal_id' => ['sometimes', 'required', 'integer', 'exists:stasiuns,id'],
            'tujuan_id' => ['sometimes', 'required', 'integer', 'exists:stasiuns,id'],
            'tanggal' => ['sometimes', 'required', 'date'],
            'jam_berangkat' => ['sometimes', 'required', 'date_format:H:i'],
            'jam_tiba' => ['sometimes', 'required', 'date_format:H:i'],
            'harga' => ['sometimes', 'required', 'integer'],
        ]);

        $jadwal->update($validated);

        return $jadwal->refresh()->load(['kereta', 'asal', 'tujuan']);
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();

        return response()->noContent();
    }
}

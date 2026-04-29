<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penumpang;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PenumpangController extends Controller
{
    public function index()
    {
        if (request()->expectsJson()) {
            return Penumpang::query()->withCount('pemesanans')->latest()->paginate(15);
        }

        return view('admin.penumpangs.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nik'  => ['required', 'digits:16', 'unique:penumpangs,nik'],
        ]);

        $penumpang = Penumpang::query()->create($validated);

        return response()->json($penumpang, 201);
    }

    public function cariNik(Request $request)
    {
        $penumpang = Penumpang::where('nik', $request->input('nik'))->first();

        if (!$penumpang) {
            return response()->json(['message' => 'Tidak ditemukan'], 404);
        }

        return $penumpang;
    }

    public function show(Penumpang $penumpang)
    {
        return $penumpang;
    }

    public function update(Request $request, Penumpang $penumpang)
    {
        $validated = $request->validate([
            'nama' => ['sometimes', 'required', 'string', 'max:255'],
            'nik'  => ['sometimes', 'required', 'digits:16', Rule::unique('penumpangs', 'nik')->ignore($penumpang->id)],
        ]);

        $penumpang->update($validated);

        return $penumpang->refresh();
    }

    public function destroy(Penumpang $penumpang)
    {
        $penumpang->delete();

        return response()->noContent();
    }
}

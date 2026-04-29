<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kereta;
use Illuminate\Http\Request;

class KeretaController extends Controller
{
    public function index()
    {
        if (request()->expectsJson()) {
            return Kereta::query()->latest()->paginate(15);
        }

        return view('admin.kereta.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kereta'   => ['required', 'string', 'max:255'],
            'nomor_kereta'  => ['required', 'string', 'max:255', 'unique:keretas,nomor_kereta'],
            'kelas'         => ['required', 'in:Eksekutif,Bisnis,Ekonomi'],
            'kapasitas'     => ['required', 'integer', 'min:1'],
        ]);

        $kereta = Kereta::query()->create($validated);

        return response()->json($kereta, 201);
    }

    public function show(Kereta $kereta)
    {
        return $kereta;
    }

    public function update(Request $request, Kereta $kereta)
    {
        $validated = $request->validate([
            'nama_kereta'   => ['sometimes', 'required', 'string', 'max:255'],
            'nomor_kereta'  => ['sometimes', 'required', 'string', 'max:255', 'unique:keretas,nomor_kereta,'.$kereta->id],
            'kelas'         => ['sometimes', 'required', 'in:Eksekutif,Bisnis,Ekonomi'],
            'kapasitas'     => ['sometimes', 'required', 'integer', 'min:1'],
        ]);

        $kereta->update($validated);

        return $kereta->refresh();
    }

    public function destroy(Kereta $kereta)
    {
        $kereta->delete();

        return response()->noContent();
    }
}

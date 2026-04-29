<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Stasiun;
use Illuminate\Http\Request;

class StasiunController extends Controller
{
    public function index()
    {
        if (request()->expectsJson()) {
            return Stasiun::query()->latest()->paginate(15);
        }

        return view('admin.stasiun.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_stasiun' => ['required', 'string', 'max:255'],
            'kota' => ['required', 'string', 'max:255'],
        ]);

        $stasiun = Stasiun::query()->create($validated);

        return response()->json($stasiun, 201);
    }

    public function show(Stasiun $stasiun)
    {
        return $stasiun;
    }

    public function update(Request $request, Stasiun $stasiun)
    {
        $validated = $request->validate([
            'nama_stasiun' => ['sometimes', 'required', 'string', 'max:255'],
            'kota' => ['sometimes', 'required', 'string', 'max:255'],
        ]);

        $stasiun->update($validated);

        return $stasiun->refresh();
    }

    public function destroy(Stasiun $stasiun)
    {
        $stasiun->delete();

        return response()->noContent();
    }
}

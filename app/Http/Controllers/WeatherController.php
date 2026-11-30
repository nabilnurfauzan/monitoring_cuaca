<?php

namespace App\Http\Controllers;

use App\Models\Weather;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
    // Tampilkan daftar semua data cuaca
    public function index()
    {
        $weathers = Weather::orderByDesc('recorded_at')->paginate(10);
        $conditions = Weather::conditions();

        return view('weather.index', compact('weathers', 'conditions'));
    }

    // Form tambah data cuaca
    public function create()
    {
        $conditions = Weather::conditions();

        return view('weather.create', compact('conditions'));
    }

    // Simpan data cuaca baru
    public function store(Request $request)
    {
        $validated = $this->validateData($request);

        Weather::create($validated);

        return redirect()->route('weather.index')->with('success', 'Data cuaca berhasil ditambahkan.');
    }

    // Detail satu data cuaca
    public function show(Weather $weather)
    {
        return view('weather.show', compact('weather'));
    }

    // Form edit data cuaca
    public function edit(Weather $weather)
    {
        $conditions = Weather::conditions();

        return view('weather.edit', compact('weather', 'conditions'));
    }

    // Update data cuaca
    public function update(Request $request, Weather $weather)
    {
        $validated = $this->validateData($request);

        $weather->update($validated);

        return redirect()->route('weather.index')->with('success', 'Data cuaca berhasil diperbarui.');
    }

    // Hapus data cuaca — dipanggil lewat AJAX (fetch) dari halaman index, mengembalikan JSON
    public function destroy(Weather $weather)
    {
        $weather->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Data cuaca berhasil dihapus.',
                'id'      => $weather->id,
            ]);
        }

        return redirect()->route('weather.index')->with('success', 'Data cuaca berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'location'    => 'required|string|max:100',
            'temperature' => 'required|numeric|min:-50|max:60',
            'humidity'    => 'required|integer|min:0|max:100',
            'wind_speed'  => 'required|numeric|min:0|max:300',
            'condition'   => 'required|string|in:' . implode(',', Weather::conditions()),
            'recorded_at' => 'required|date',
        ]);
    }
}

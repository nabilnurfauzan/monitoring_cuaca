@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Lokasi</label>
        <input type="text" name="location" class="form-control"
               value="{{ old('location', $weather->location ?? '') }}" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Kondisi Cuaca</label>
        <select name="condition" class="form-select" required>
            <option value="">-- Pilih Kondisi --</option>
            @foreach ($conditions as $c)
                <option value="{{ $c }}" {{ old('condition', $weather->condition ?? '') == $c ? 'selected' : '' }}>
                    {{ $c }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">Suhu (°C)</label>
        <input type="number" step="0.1" name="temperature" class="form-control"
               value="{{ old('temperature', $weather->temperature ?? '') }}" required>
    </div>

    <div class="col-md-4">
        <label class="form-label">Kelembapan (%)</label>
        <input type="number" name="humidity" class="form-control"
               value="{{ old('humidity', $weather->humidity ?? '') }}" min="0" max="100" required>
    </div>

    <div class="col-md-4">
        <label class="form-label">Kecepatan Angin (km/jam)</label>
        <input type="number" step="0.1" name="wind_speed" class="form-control"
               value="{{ old('wind_speed', $weather->wind_speed ?? '') }}" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Waktu Pencatatan</label>
        <input type="datetime-local" name="recorded_at" class="form-control"
               value="{{ old('recorded_at', isset($weather) ? $weather->recorded_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}" required>
    </div>
</div>

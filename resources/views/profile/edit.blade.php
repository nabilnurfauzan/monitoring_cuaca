@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<h4 class="mb-3"><i class="bi bi-person-circle"></i> Profil Saya</h4>

<div class="card">
    <div class="card-body">
        <form id="profileForm" enctype="multipart/form-data">
            <div class="text-center mb-4">
                <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) }}"
                     id="avatarPreview" class="rounded-circle border" width="120" height="120" style="object-fit: cover;">
                <div class="mt-2">
                    <label class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-camera"></i> Ganti Foto
                        <input type="file" name="avatar" id="avatarInput" accept="image/*" class="d-none">
                    </label>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ $user->name }}" required>
                    <div class="invalid-feedback" id="error-name"></div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ $user->email }}" required>
                    <div class="invalid-feedback" id="error-email"></div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" name="phone" id="phone" class="form-control" value="{{ $user->phone }}">
                    <div class="invalid-feedback" id="error-phone"></div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Lokasi</label>
                    <input type="text" name="location" id="location" class="form-control" value="{{ $user->location }}">
                    <div class="invalid-feedback" id="error-location"></div>
                </div>

                <div class="col-12">
                    <label class="form-label">Bio</label>
                    <textarea name="bio" id="bio" class="form-control" rows="3">{{ $user->bio }}</textarea>
                    <div class="invalid-feedback" id="error-bio"></div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-4" id="btnSaveProfile">
                <span class="spinner-border spinner-border-sm d-none" id="profileSpinner"></span>
                <i class="bi bi-save" id="profileSaveIcon"></i> Simpan Perubahan
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Preview foto begitu dipilih
document.getElementById('avatarInput').addEventListener('change', function (e) {
    const file = e.target.files[0];
    if (file) {
        document.getElementById('avatarPreview').src = URL.createObjectURL(file);
    }
});

// Update profil lewat AJAX — tanpa reload halaman
document.getElementById('profileForm').addEventListener('submit', function (e) {
    e.preventDefault();

    const btn = document.getElementById('btnSaveProfile');
    const spinner = document.getElementById('profileSpinner');
    const icon = document.getElementById('profileSaveIcon');

    ['name', 'email', 'phone', 'location', 'bio'].forEach(field => {
        document.getElementById(field).classList.remove('is-invalid');
        document.getElementById('error-' + field).textContent = '';
    });

    btn.disabled = true;
    spinner.classList.remove('d-none');
    icon.classList.add('d-none');

    const formData = new FormData(this);

    fetch("{{ route('profile.update') }}", {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN,
            'Accept': 'application/json',
        },
        body: formData,
    })
    .then(async res => {
        const data = await res.json();
        if (!res.ok) throw data;
        return data;
    })
    .then(data => {
        showToast(data.message, true);
        if (data.avatar_url) {
            document.getElementById('avatarPreview').src = data.avatar_url;
        }
    })
    .catch(err => {
        if (err.errors) {
            Object.keys(err.errors).forEach(field => {
                const input = document.getElementById(field);
                const errEl = document.getElementById('error-' + field);
                if (input && errEl) {
                    input.classList.add('is-invalid');
                    errEl.textContent = err.errors[field][0];
                }
            });
            showToast('Periksa kembali data yang diisi.', false);
        } else {
            showToast('Gagal memperbarui profil.', false);
        }
    })
    .finally(() => {
        btn.disabled = false;
        spinner.classList.add('d-none');
        icon.classList.remove('d-none');
    });
});
</script>
@endpush
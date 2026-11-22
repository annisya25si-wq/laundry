@extends('layouts.pelanggan')

@section('title', 'Profil Saya')

@section('content')
    @if(session('success'))
        <div class="alert alert-success rounded-4 border-0 shadow-sm mb-4">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4">
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Profil Saya</h3>
        <p class="text-muted mb-0">Lengkapi informasi kontak dan alamat untuk memudahkan layanan laundry Anda.</p>
    </div>

    <div class="row g-4">
        <!-- Kartu Ringkasan Akun -->
        <div class="col-lg-4">
            <div class="card-pink p-4 text-center h-100">
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle text-white fw-bold shadow-sm"
                     style="width: 84px; height: 84px; font-size: 2rem; background: #ff4d8d;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                <p class="text-muted small mb-2">{{ '@' . $user->username }}</p>
                <span class="badge bg-pink-soft text-pink px-3 py-2 rounded-pill mb-3">
                    Pelanggan Aktif
                </span>

                <div class="border-top pt-3 text-start small">
                    <div class="mb-2">
                        <span class="text-muted d-block">Email</span>
                        <span class="fw-semibold text-dark">{{ $user->email }}</span>
                    </div>
                    <div class="mb-2">
                        <span class="text-muted d-block">No. HP / WhatsApp</span>
                        <span class="fw-semibold text-dark">{{ $user->no_hp ?? 'Belum diisi' }}</span>
                    </div>
                    <div>
                        <span class="text-muted d-block">Alamat</span>
                        <span class="fw-semibold text-dark">{{ $user->alamat ?? 'Belum diisi' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Edit Profil & Ubah Password -->
        <div class="col-lg-8">
            <!-- Form Informasi Pribadi -->
            <div class="card-pink p-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-person-lines-fill text-pink me-2"></i>Informasi Pribadi</h5>
                <form action="{{ route('pelanggan.profil.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control rounded-3" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Username</label>
                            <input type="text" name="username" class="form-control rounded-3" value="{{ old('username', $user->username) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Alamat Email</label>
                            <input type="email" name="email" class="form-control rounded-3" value="{{ old('email', $user->email) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nomor HP / WhatsApp</label>
                            <input type="text" name="no_hp" class="form-control rounded-3" placeholder="Contoh: 081234567890" value="{{ old('no_hp', $user->no_hp) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Alamat Lengkap</label>
                            <textarea name="alamat" rows="3" class="form-control rounded-3" placeholder="Masukkan alamat lengkap Anda...">{{ old('alamat', $user->alamat) }}</textarea>
                        </div>
                    </div>

                    <div class="mt-4 text-end">
                        <button type="submit" class="btn btn-pink rounded-pill px-4 py-2 fw-semibold">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            <!-- Form Ganti Password -->
            <div class="card-pink p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-shield-lock-fill text-pink me-2"></i>Ubah Kata Sandi</h5>
                <form action="{{ route('pelanggan.profil.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label small fw-semibold">Password Lama</label>
                            <input type="password" name="current_password" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Password Baru</label>
                            <input type="password" name="password" class="form-control rounded-3" placeholder="Minimal 6 karakter" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" class="form-control rounded-3" required>
                        </div>
                    </div>

                    <div class="mt-4 text-end">
                        <button type="submit" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold">
                            Perbarui Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
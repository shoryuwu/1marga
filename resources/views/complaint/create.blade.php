@extends('layouts.app')

@section('title', 'Form Pengaduan Warga - Kelurahan Marga Sari')
@section('meta_description', 'Sampaikan pengaduan dan aspirasi Anda kepada Kelurahan Marga Sari melalui form pengaduan online.')

@section('content')
<section class="bg-primary text-white py-4 py-md-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-6 fw-bold">Form Pengaduan Warga</h1>
                <p class="lead mb-0">Sampaikan aspirasi, keluhan, dan saran Anda untuk kemajuan bersama</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('complaint.track') }}" class="btn btn-outline-light">
                    <i class="bi bi-search me-2"></i>Lacak Pengaduan
                </a>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="card shadow-sm border-0">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="bi bi-megaphone fs-4"></i>
                            </div>
                            <h3 class="fw-bold">Formulir Pengaduan</h3>
                            <p class="text-muted">Isi formulir di bawah ini dengan lengkap dan jelas</p>
                        </div>

                        <form action="{{ route('complaint.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            <!-- Data Pelapor -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5 class="fw-bold text-primary mb-3">
                                        <i class="bi bi-person me-2"></i>Data Pelapor
                                    </h5>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="nama_pelapor" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nama_pelapor') is-invalid @enderror" 
                                           id="nama_pelapor" name="nama_pelapor" value="{{ old('nama_pelapor') }}" required>
                                    @error('nama_pelapor')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="telepon_pelapor" class="form-label">Nomor Telepon/HP <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control @error('telepon_pelapor') is-invalid @enderror" 
                                           id="telepon_pelapor" name="telepon_pelapor" value="{{ old('telepon_pelapor') }}" required>
                                    @error('telepon_pelapor')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="email_pelapor" class="form-label">Email</label>
                                    <input type="email" class="form-control @error('email_pelapor') is-invalid @enderror" 
                                           id="email_pelapor" name="email_pelapor" value="{{ old('email_pelapor') }}">
                                    @error('email_pelapor')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="alamat_pelapor" class="form-label">Alamat <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('alamat_pelapor') is-invalid @enderror" 
                                              id="alamat_pelapor" name="alamat_pelapor" rows="3" required>{{ old('alamat_pelapor') }}</textarea>
                                    @error('alamat_pelapor')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Data Pengaduan -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5 class="fw-bold text-primary mb-3">
                                        <i class="bi bi-file-text me-2"></i>Detail Pengaduan
                                    </h5>
                                </div>

                                <div class="col-md-8 mb-3">
                                    <label for="judul_pengaduan" class="form-label">Judul Pengaduan <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('judul_pengaduan') is-invalid @enderror" 
                                           id="judul_pengaduan" name="judul_pengaduan" value="{{ old('judul_pengaduan') }}" 
                                           placeholder="Ringkasan singkat pengaduan Anda" required>
                                    @error('judul_pengaduan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="prioritas" class="form-label">Tingkat Prioritas <span class="text-danger">*</span></label>
                                    <select class="form-select @error('prioritas') is-invalid @enderror" id="prioritas" name="prioritas" required>
                                        <option value="">Pilih Prioritas</option>
                                        <option value="rendah" {{ old('prioritas') == 'rendah' ? 'selected' : '' }}>Rendah</option>
                                        <option value="sedang" {{ old('prioritas') == 'sedang' ? 'selected' : '' }}>Sedang</option>
                                        <option value="tinggi" {{ old('prioritas') == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                                    </select>
                                    @error('prioritas')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 mb-3">
                                    <label for="kategori" class="form-label">Kategori Pengaduan <span class="text-danger">*</span></label>
                                    <select class="form-select @error('kategori') is-invalid @enderror" id="kategori" name="kategori" required>
                                        <option value="">Pilih Kategori</option>
                                        @foreach($categories as $key => $value)
                                            <option value="{{ $key }}" {{ old('kategori') == $key ? 'selected' : '' }}>{{ $value }}</option>
                                        @endforeach
                                    </select>
                                    @error('kategori')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 mb-3">
                                    <label for="deskripsi_pengaduan" class="form-label">Deskripsi Pengaduan <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('deskripsi_pengaduan') is-invalid @enderror" 
                                              id="deskripsi_pengaduan" name="deskripsi_pengaduan" rows="6" 
                                              placeholder="Jelaskan detail pengaduan Anda dengan lengkap..." required>{{ old('deskripsi_pengaduan') }}</textarea>
                                    @error('deskripsi_pengaduan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 mb-3">
                                    <label for="foto_pendukung" class="form-label">Foto Pendukung</label>
                                    <input type="file" class="form-control @error('foto_pendukung') is-invalid @enderror" 
                                           id="foto_pendukung" name="foto_pendukung" accept="image/*">
                                    <div class="form-text">
                                        <i class="bi bi-info-circle me-1"></i>Upload foto pendukung jika ada (maksimal 2MB, format: JPG, PNG, GIF)
                                    </div>
                                    @error('foto_pendukung')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Buttons -->
                            <div class="row">
                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
                                            <i class="bi bi-arrow-left me-2"></i>Kembali
                                        </a>
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="bi bi-send me-2"></i>Kirim Pengaduan
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Info Box -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-4 mb-3 mb-md-0">
                                <i class="bi bi-clock text-primary fs-2 mb-2"></i>
                                <h6 class="fw-bold">Respon Cepat</h6>
                                <small class="text-muted">Pengaduan akan ditanggapi maksimal 3x24 jam</small>
                            </div>
                            <div class="col-md-4 mb-3 mb-md-0">
                                <i class="bi bi-shield-check text-primary fs-2 mb-2"></i>
                                <h6 class="fw-bold">Data Aman</h6>
                                <small class="text-muted">Informasi pribadi Anda dijamin keamanannya</small>
                            </div>
                            <div class="col-md-4">
                                <i class="bi bi-people text-primary fs-2 mb-2"></i>
                                <h6 class="fw-bold">Tim Profesional</h6>
                                <small class="text-muted">Ditangani oleh tim yang berpengalaman</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
.form-control:focus, .form-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

.card {
    transition: all 0.3s ease;
}

.btn-primary {
    background: linear-gradient(135deg, #0d6efd 0%, #0056b3 100%);
    border: none;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #0056b3 0%, #003f82 100%);
}

@media (max-width: 768px) {
    .display-6 {
        font-size: 2rem;
    }
    
    .card-body {
        padding: 1.5rem !important;
    }
}
</style>
@endpush

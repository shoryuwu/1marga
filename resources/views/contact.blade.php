@extends('layouts.app')

@section('title', 'Kontak - Kelurahan Marga Sari')
@section('meta_description', 'Hubungi Kelurahan Marga Sari untuk berbagai keperluan administrasi dan pelayanan publik.')

@section('content')
<!-- Page Header -->
<section class="bg-primary text-white py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <h1 class="display-5 fw-bold">Hubungi Kami</h1>
                <p class="lead">Kami siap membantu Anda dengan berbagai keperluan administrasi dan pelayanan publik</p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form & Info -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Contact Form -->
            <div class="col-lg-8 mb-5">
                <div class="card border-0 shadow-lg">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">
                            <i class="bi bi-envelope me-2"></i>Kirim Pesan
                        </h4>
                    </div>
                    <div class="card-body p-4">
                        @if(session('success'))
                            <div class="alert alert-success">
                                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                            </div>
                        @endif

                        <form action="#" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">
                                        <i class="bi bi-person me-1"></i>Nama Lengkap <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           id="name" 
                                           name="name" 
                                           value="{{ old('name', Auth::user()->name ?? '') }}" 
                                           required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">
                                        <i class="bi bi-envelope me-1"></i>Email <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" 
                                           class="form-control @error('email') is-invalid @enderror" 
                                           id="email" 
                                           name="email" 
                                           value="{{ old('email', Auth::user()->email ?? '') }}" 
                                           required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label">
                                        <i class="bi bi-telephone me-1"></i>No. Telepon
                                    </label>
                                    <input type="text" 
                                           class="form-control @error('phone') is-invalid @enderror" 
                                           id="phone" 
                                           name="phone" 
                                           value="{{ old('phone', Auth::user()->phone ?? '') }}">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="subject" class="form-label">
                                        <i class="bi bi-tag me-1"></i>Subjek <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select @error('subject') is-invalid @enderror" 
                                            id="subject" 
                                            name="subject" 
                                            required>
                                        <option value="">Pilih Subjek</option>
                                        <option value="layanan" {{ old('subject') == 'layanan' ? 'selected' : '' }}>
                                            Informasi Layanan
                                        </option>
                                        <option value="administrasi" {{ old('subject') == 'administrasi' ? 'selected' : '' }}>
                                            Bantuan Administrasi
                                        </option>
                                        <option value="pengaduan" {{ old('subject') == 'pengaduan' ? 'selected' : '' }}>
                                            Pengaduan
                                        </option>
                                        <option value="saran" {{ old('subject') == 'saran' ? 'selected' : '' }}>
                                            Saran & Masukan
                                        </option>
                                        <option value="lainnya" {{ old('subject') == 'lainnya' ? 'selected' : '' }}>
                                            Lainnya
                                        </option>
                                    </select>
                                    @error('subject')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            @auth
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="rt" class="form-label">
                                        <i class="bi bi-house me-1"></i>RT/RW
                                    </label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="rt" 
                                           name="rt" 
                                           value="RT {{ Auth::user()->rt }}/RW {{ Auth::user()->rw }}" 
                                           readonly>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="address" class="form-label">
                                        <i class="bi bi-geo-alt me-1"></i>Alamat
                                    </label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="address" 
                                           name="address" 
                                           value="{{ Auth::user()->address }}" 
                                           readonly>
                                </div>
                            </div>
                            @endauth

                            <div class="mb-3">
                                <label for="message" class="form-label">
                                    <i class="bi bi-chat-text me-1"></i>Pesan <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control @error('message') is-invalid @enderror" 
                                          id="message" 
                                          name="message" 
                                          rows="6" 
                                          placeholder="Tuliskan pesan Anda di sini..."
                                          required>{{ old('message') }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="privacy" required>
                                    <label class="form-check-label" for="privacy">
                                        Saya setuju bahwa data yang saya berikan akan digunakan untuk keperluan pelayanan
                                    </label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg px-4">
                                <i class="bi bi-send me-2"></i>Kirim Pesan
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="col-lg-4">
                <div class="sticky-top" style="top: 2rem;">
                    <!-- Office Info -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="bi bi-building me-2"></i>Kantor Kelurahan
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <h6 class="text-primary mb-2">
                                    <i class="bi bi-geo-alt me-2"></i>Alamat
                                </h6>
                                <p class="mb-0">
                                    Jl. Marga Sari No. 123<br>
                                    Balikpapan Utara, Balikpapan<br>
                                    Kalimantan Timur 76127
                                </p>
                            </div>

                            <div class="mb-3">
                                <h6 class="text-primary mb-2">
                                    <i class="bi bi-telephone me-2"></i>Telepon
                                </h6>
                                <p class="mb-1">(0542) 123-456</p>
                                <p class="mb-0">(0542) 123-457 (Fax)</p>
                            </div>

                            <div class="mb-3">
                                <h6 class="text-primary mb-2">
                                    <i class="bi bi-envelope me-2"></i>Email
                                </h6>
                                <p class="mb-1">admin@margasari.id</p>
                                <p class="mb-0">info@margasari.id</p>
                            </div>

                            <div>
                                <h6 class="text-primary mb-2">
                                    <i class="bi bi-whatsapp me-2"></i>WhatsApp
                                </h6>
                                <p class="mb-0">0812-3456-7890</p>
                            </div>
                        </div>
                    </div>

                    <!-- Office Hours -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">
                                <i class="bi bi-clock me-2"></i>Jam Pelayanan
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="d-flex justify-content-between">
                                        <span>Senin - Kamis</span>
                                        <span class="fw-bold">08:00 - 16:00</span>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="d-flex justify-content-between">
                                        <span>Jumat</span>
                                        <span class="fw-bold">08:00 - 11:30</span>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="d-flex justify-content-between">
                                        <span>Sabtu - Minggu</span>
                                        <span class="text-danger fw-bold">Tutup</span>
                                    </div>
                                </div>
                            </div>
                            
                            <hr>
                            
                            <div class="alert alert-warning mb-0">
                                <small>
                                    <i class="bi bi-info-circle me-1"></i>
                                    Pelayanan darurat dapat menghubungi nomor WhatsApp
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Emergency Contacts -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-danger text-white">
                            <h5 class="mb-0">
                                <i class="bi bi-exclamation-triangle me-2"></i>Kontak Darurat
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <h6 class="mb-2">Polsek Balikpapan Utara</h6>
                                <p class="mb-0">
                                    <i class="bi bi-telephone me-2"></i>(0542) 111-222
                                </p>
                            </div>

                            <div class="mb-3">
                                <h6 class="mb-2">Puskesmas Marga Sari</h6>
                                <p class="mb-0">
                                    <i class="bi bi-telephone me-2"></i>(0542) 333-444
                                </p>
                            </div>

                            <div class="mb-3">
                                <h6 class="mb-2">Pemadam Kebakaran</h6>
                                <p class="mb-0">
                                    <i class="bi bi-telephone me-2"></i>113
                                </p>
                            </div>

                            <div>
                                <h6 class="mb-2">Ambulans</h6>
                                <p class="mb-0">
                                    <i class="bi bi-telephone me-2"></i>118 / 119
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="fw-bold">Lokasi Kantor</h2>
            <p class="text-muted">Temukan kami di peta berikut</p>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <!-- Placeholder for Google Maps -->
                        <div class="bg-light text-center py-5" style="min-height: 400px;">
                            <i class="bi bi-geo-alt text-primary" style="font-size: 4rem;"></i>
                            <h4 class="mt-3">Peta Lokasi</h4>
                            <p class="text-muted">
                                Jl. Marga Sari No. 123, Balikpapan Utara<br>
                                Kalimantan Timur 76127
                            </p>
                            <button class="btn btn-primary" onclick="openMap()">
                                <i class="bi bi-map me-2"></i>Buka di Google Maps
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
function openMap() {
    // Koordinat perkiraan untuk Balikpapan Utara
    const lat = -1.2379;
    const lng = 116.8289;
    const url = `https://www.google.com/maps/search/?api=1&query=${lat},${lng}&query_place_id=ChIJ0YWnfBIuOC4RkBGBfDOTr0M`;
    window.open(url, '_blank');
}

// Phone number formatting
document.getElementById('phone').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.startsWith('0')) {
        e.target.value = value;
    } else if (value.startsWith('8')) {
        e.target.value = '0' + value;
    }
});

// Form submission (placeholder - implement actual submission logic)
document.querySelector('form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Show success message (placeholder)
    alert('Terima kasih! Pesan Anda telah dikirim. Kami akan segera menghubungi Anda.');
    
    // Reset form
    this.reset();
});
</script>
@endpush

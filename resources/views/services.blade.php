@extends('layouts.app')

@section('title', 'Layanan - Kelurahan Marga Sari')
@section('meta_description', 'Daftar lengkap layanan publik yang tersedia di Kelurahan Marga Sari, Kota Balikpapan.')

@section('content')
<!-- Page Header -->
<section class="bg-primary text-white py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <h1 class="display-5 fw-bold">Layanan Kelurahan</h1>
                <p class="lead">Berbagai layanan publik yang tersedia untuk memudahkan urusan administrasi Anda</p>
            </div>
        </div>
    </div>
</section>

<!-- Services Grid -->
<section class="py-5">
    <div class="container">
        @if($services->count() > 0)
            <div class="row g-4">
                @foreach($services as $service)
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm service-card">
                        <div class="card-body p-4">
                            <div class="text-center mb-4">
                                <div class="service-icon bg-primary text-white rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3">
                                    <i class="bi {{ $service->icon ?? 'bi-gear' }}" style="font-size: 2rem;"></i>
                                </div>
                                <h5 class="card-title fw-bold">{{ $service->name }}</h5>
                            </div>
                            
                            <p class="card-text text-muted mb-4">{{ $service->description }}</p>
                            
                            <div class="mb-3">
                                <h6 class="text-primary mb-2">
                                    <i class="bi bi-clock me-2"></i>Waktu Proses
                                </h6>
                                <p class="mb-0 small">
                                    @if($service->processing_days)
                                        {{ $service->processing_days }} hari kerja
                                    @else
                                        Selesai hari itu juga
                                    @endif
                                </p>
                            </div>
                            
                            <div class="mb-3">
                                <h6 class="text-primary mb-2">
                                    <i class="bi bi-cash me-2"></i>Biaya
                                </h6>
                                <p class="mb-0 small">
                                    @if($service->fee > 0)
                                        <span class="fw-bold text-success">Rp {{ number_format($service->fee, 0, ',', '.') }}</span>
                                    @else
                                        <span class="fw-bold text-success">Gratis</span>
                                    @endif
                                </p>
                            </div>
                            
                            @if($service->contact_person)
                            <div class="mb-3">
                                <h6 class="text-primary mb-2">
                                    <i class="bi bi-person me-2"></i>Contact Person
                                </h6>
                                <p class="mb-0 small">{{ $service->contact_person }}</p>
                                @if($service->phone)
                                    <p class="mb-0 small">
                                        <i class="bi bi-telephone me-1"></i>{{ $service->phone }}
                                    </p>
                                @endif
                            </div>
                            @endif
                        </div>
                        
                        <div class="card-footer bg-transparent border-0 pt-0">
                            <button class="btn btn-outline-primary w-100" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#serviceModal{{ $service->id }}">
                                <i class="bi bi-info-circle me-2"></i>Detail Layanan
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Service Detail Modal -->
                <div class="modal fade" id="serviceModal{{ $service->id }}" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">
                                    <i class="bi {{ $service->icon ?? 'bi-gear' }} me-2"></i>
                                    {{ $service->name }}
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <h6 class="text-primary mb-3">
                                            <i class="bi bi-info-circle me-2"></i>Deskripsi Layanan
                                        </h6>
                                        <p>{{ $service->description }}</p>
                                        
                                        <div class="mb-3">
                                            <strong>Waktu Proses:</strong> 
                                            @if($service->processing_days)
                                                {{ $service->processing_days }} hari kerja
                                            @else
                                                Selesai hari itu juga
                                            @endif
                                        </div>
                                        
                                        <div class="mb-3">
                                            <strong>Biaya:</strong> 
                                            @if($service->fee > 0)
                                                <span class="text-success">Rp {{ number_format($service->fee, 0, ',', '.') }}</span>
                                            @else
                                                <span class="text-success">Gratis</span>
                                            @endif
                                        </div>
                                        
                                        @if($service->contact_person)
                                        <div class="mb-3">
                                            <strong>Contact Person:</strong> {{ $service->contact_person }}
                                            @if($service->phone)
                                                <br><i class="bi bi-telephone me-1"></i>{{ $service->phone }}
                                            @endif
                                        </div>
                                        @endif
                                    </div>
                                    
                                    <div class="col-md-6">
                                        @if($service->requirements)
                                        <h6 class="text-primary mb-3">
                                            <i class="bi bi-list-check me-2"></i>Persyaratan
                                        </h6>
                                        <div class="requirements">
                                            {!! nl2br(e($service->requirements)) !!}
                                        </div>
                                        @endif
                                        
                                        @if($service->process)
                                        <h6 class="text-primary mb-3 mt-4">
                                            <i class="bi bi-arrow-right-circle me-2"></i>Alur Proses
                                        </h6>
                                        <div class="process">
                                            {!! nl2br(e($service->process)) !!}
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    Tutup
                                </button>
                                @auth
                                <a href="{{ route('contact') }}" class="btn btn-primary">
                                    <i class="bi bi-envelope me-2"></i>Ajukan Permohonan
                                </a>
                                @else
                                <a href="{{ route('login') }}" class="btn btn-primary">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Login untuk Ajukan
                                </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-card-list text-muted" style="font-size: 5rem;"></i>
                <h3 class="mt-4 text-muted">Belum Ada Layanan</h3>
                <p class="text-muted">Layanan akan segera tersedia. Silakan hubungi kantor kelurahan untuk informasi lebih lanjut.</p>
                <a href="{{ route('contact') }}" class="btn btn-primary">
                    <i class="bi bi-telephone me-2"></i>Hubungi Kami
                </a>
            </div>
        @endif
    </div>
</section>

<!-- Service Hours -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4">
                <h2 class="fw-bold mb-4">Jam Pelayanan</h2>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary text-white rounded p-2 me-3">
                                <i class="bi bi-clock"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">Senin - Kamis</h6>
                                <small class="text-muted">08:00 - 16:00 WITA</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <div class="bg-success text-white rounded p-2 me-3">
                                <i class="bi bi-clock"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">Jumat</h6>
                                <small class="text-muted">08:00 - 11:30 WITA</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4 p-3 bg-warning rounded">
                    <h6 class="mb-2">
                        <i class="bi bi-exclamation-triangle me-2"></i>Penting!
                    </h6>
                    <small>
                        Pastikan Anda membawa dokumen asli dan fotokopi yang diperlukan. 
                        Untuk layanan tertentu, disarankan untuk membuat janji temu terlebih dahulu.
                    </small>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-telephone me-2"></i>Informasi Kontak
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <h6>Kantor Kelurahan</h6>
                            <p class="mb-1">
                                <i class="bi bi-geo-alt me-2 text-primary"></i>
                                Jl. Marga Sari No. 123, Balikpapan Utara
                            </p>
                            <p class="mb-1">
                                <i class="bi bi-telephone me-2 text-primary"></i>
                                (0542) 123-456
                            </p>
                            <p class="mb-0">
                                <i class="bi bi-envelope me-2 text-primary"></i>
                                admin@margasari.id
                            </p>
                        </div>
                        
                        <div class="mb-3">
                            <h6>WhatsApp</h6>
                            <p class="mb-0">
                                <i class="bi bi-whatsapp me-2 text-success"></i>
                                0812-3456-7890
                            </p>
                        </div>
                        
                        <a href="{{ route('contact') }}" class="btn btn-primary w-100">
                            <i class="bi bi-envelope me-2"></i>Kirim Pesan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
.service-card {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}

.service-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}

.service-icon {
    width: 80px;
    height: 80px;
}

.requirements,
.process {
    font-size: 0.9rem;
    line-height: 1.6;
}

.requirements ul,
.process ul {
    padding-left: 1.2rem;
}

.requirements li,
.process li {
    margin-bottom: 0.5rem;
}

@media (max-width: 768px) {
    .service-icon {
        width: 60px;
        height: 60px;
    }
    
    .service-icon i {
        font-size: 1.5rem !important;
    }
}
</style>
@endpush

@extends('layouts.app')

@section('title', 'Detail RT ' . $rt->rt_code . ' - Kelurahan Marga Sari')

@section('content')
<section class="bg-primary text-white py-5">
  <div class="container">
    <h1 class="display-6 fw-bold">Detail RT {{ $rt->rt_code }} / RW {{ $rt->rw_code }}</h1>
    <p class="mb-0">Informasi ketua RT, statistik penduduk, dan lokasi</p>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
          <div class="card-header bg-white">
            <h5 class="mb-0"><i class="bi bi-person-badge me-2"></i>Ketua RT</h5>
          </div>
          <div class="card-body">
            <div class="row align-items-center">
              <div class="col-md-8">
                <h4 class="fw-bold mb-1">{{ $rt->ketua_rt_name ?? 'Belum diisi' }}</h4>
                <div class="text-muted mb-2">Ketua RT {{ $rt->rt_code }} / RW {{ $rt->rw_code }}</div>
                <div><i class="bi bi-telephone me-2"></i>{{ $rt->ketua_rt_phone ?? '-' }}</div>
              </div>
              <div class="col-md-4 text-md-end">
                <a href="tel:{{ $rt->ketua_rt_phone }}" class="btn btn-primary">
                  <i class="bi bi-telephone me-2"></i>Hubungi
                </a>
              </div>
            </div>
          </div>
        </div>

        <div class="card border-0 shadow-sm">
          <div class="card-header bg-white">
            <h5 class="mb-0"><i class="bi bi-geo-alt me-2"></i>Lokasi RT</h5>
          </div>
          <div class="card-body p-0">
            <link rel="stylesheet" href="{{ asset('leaflet.css') }}">
            <div id="map" style="height: 420px;"></div>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
          <div class="card-header bg-white">
            <h5 class="mb-0"><i class="bi bi-bar-chart-line me-2"></i>Statistik Warga</h5>
          </div>
          <div class="card-body">
            <div class="row text-center">
              <div class="col-6 mb-3">
                <div class="text-primary"><i class="bi bi-people" style="font-size: 2rem;"></i></div>
                <h4 class="fw-bold mb-0">{{ $rt->num_population }}</h4>
                <small class="text-muted">Total Warga</small>
              </div>
              <div class="col-6 mb-3">
                <div class="text-success"><i class="bi bi-house" style="font-size: 2rem;"></i></div>
                <h4 class="fw-bold mb-0">{{ $rt->num_households }}</h4>
                <small class="text-muted">KK</small>
              </div>
              <div class="col-6">
                <div class="text-info"><i class="bi bi-gender-male" style="font-size: 2rem;"></i></div>
                <h4 class="fw-bold mb-0">{{ $rt->num_male }}</h4>
                <small class="text-muted">Laki-laki</small>
              </div>
              <div class="col-6">
                <div class="text-danger"><i class="bi bi-gender-female" style="font-size: 2rem;"></i></div>
                <h4 class="fw-bold mb-0">{{ $rt->num_female }}</h4>
                <small class="text-muted">Perempuan</small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="mt-4">
      <a href="{{ route('rt.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali ke Data RT
      </a>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('leaflet.js') }}"></script>
<script>
  const lat = {{ $rt->latitude ?? 'null' }};
  const lng = {{ $rt->longitude ?? 'null' }};
  const map = L.map('map').setView([lat ?? -1.2379, lng ?? 116.8289], lat && lng ? 16 : 13);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap contributors'
  }).addTo(map);

  if (lat && lng) {
    L.marker([lat, lng]).addTo(map).bindPopup('RT {{ $rt->rt_code }}');
  }
</script>
@endpush


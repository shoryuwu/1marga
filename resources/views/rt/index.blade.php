@extends('layouts.app')

@section('title', 'Data RT - Kelurahan Marga Sari')
@section('meta_description', 'Peta persebaran RT dan statistik per RT di Kelurahan Marga Sari, Kota Balikpapan.')

@section('content')
<section class="bg-primary text-white py-4 py-md-5">
    <div class="container">
        <h1 class="display-5 display-md-4 fw-bold mobile-title">Data RT Kelurahan Marga Sari</h1>
        <p class="lead mb-0 mobile-subtitle">Persebaran lokasi RT dan statistik singkat</p>
    </div>
  </section>

  <section class="py-5">
    <div class="container">
      <!-- Search Form -->
      <div class="row mb-4">
        <div class="col-12">
          <div class="card border-0 shadow-sm">
            <div class="card-body">
              <form method="GET" action="{{ route('rt.index') }}" class="mobile-search-form">
                <div class="mb-3 mb-md-0 flex-grow-1">
                  <div class="input-group">
                    <span class="input-group-text bg-light border-end-0">
                      <i class="bi bi-search"></i>
                    </span>
                    <input 
                      type="text" 
                      class="form-control border-start-0" 
                      name="search" 
                      value="{{ $search }}" 
                      placeholder="Cari RT, RW, atau nama ketua..." 
                      style="border-left: none !important; box-shadow: none;"
                    >
                  </div>
                </div>
                <div class="d-grid d-md-flex gap-2">
                  <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i><span class="d-none d-sm-inline">Cari</span>
                  </button>
                  @if($search)
                    <a href="{{ route('rt.index') }}" class="btn btn-outline-secondary">
                      <i class="bi bi-x-circle me-1"></i><span class="d-none d-sm-inline">Reset</span>
                    </a>
                  @endif
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>

      <!-- Mobile First: List RT di atas, Map di bawah -->
      <div class="row g-4">
        <!-- Daftar RT - Prioritas utama di mobile -->
        <div class="col-12 col-lg-4 order-1 order-lg-2">
          <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">
              <h5 class="mb-0"><i class="bi bi-list-ol me-2"></i>Daftar RT</h5>
              <span class="badge bg-secondary">{{ $rts->total() }} RT</span>
            </div>
            <div class="card-body p-0 mobile-rt-list" style="max-height: 400px; overflow-y: auto;">
              @if($rts->count() > 0)
                <div class="list-group list-group-flush">
                  @foreach($rts as $rt)
                  <a href="{{ route('rt.show', $rt->rt_code) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-start-0 border-end-0">
                    <div>
                      <strong class="text-primary">RT {{ $rt->rt_code }}</strong>
                      <div class="small text-muted">RW {{ $rt->rw_code }}</div>
                      @if($rt->ketua_rt_name)
                        <div class="small text-success">{{ $rt->ketua_rt_name }}</div>
                      @endif
                    </div>
                    <div class="text-end">
                      <span class="badge bg-primary rounded-pill">{{ $rt->num_population ?? 0 }}</span>
                      <div class="small text-muted">warga</div>
                    </div>
                  </a>
                  @endforeach
                </div>
              @else
                <div class="text-center py-4 text-muted">
                  <i class="bi bi-search display-6 mb-3"></i>
                  <p class="mb-0">Tidak ada RT yang ditemukan</p>
                  @if($search)
                    <p class="small">untuk pencarian "{{ $search }}"</p>
                  @endif
                </div>
              @endif
            </div>
            @if($rts->hasPages())
              <div class="card-footer bg-white">
                <div class="d-flex justify-content-center">
                  {{ $rts->appends(request()->query())->links('pagination::bootstrap-4') }}
                </div>
              </div>
            @endif
          </div>
        </div>

        <!-- Map - Di bawah untuk mobile, di samping untuk desktop -->
        <div class="col-12 col-lg-8 order-2 order-lg-1">
          <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
              <h5 class="mb-0"><i class="bi bi-geo-alt me-2"></i>Peta Persebaran RT</h5>
            </div>
            <div class="card-body p-0">
              <link rel="stylesheet" href="{{ asset('leaflet.css') }}">
              <div id="map" class="mobile-map"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection

@push('scripts')
<script src="{{ asset('leaflet.js') }}"></script>
<script>
  const points = @json($mapPoints);
  const center = points.length ? [points[0].lat, points[0].lng] : [-1.2379, 116.8289];
  const map = L.map('map').setView(center, 13);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap contributors'
  }).addTo(map);

  const populationToColor = (pop) => {
    if (pop >= 600) return '#d73027';
    if (pop >= 450) return '#fc8d59';
    if (pop >= 300) return '#fee08b';
    return '#91cf60';
  };

  points.forEach(p => {
    const marker = L.circleMarker([p.lat, p.lng], {
      radius: 10,
      color: '#333',
      weight: 1,
      fillColor: populationToColor(p.num_population || 0),
      fillOpacity: 0.85
    }).addTo(map);

    const popup = `
      <div>
        <strong>${p.name}</strong><br>
        Ketua: ${p.ketua_rt_name ?? '-'}<br>
        Telp: ${p.ketua_rt_phone ?? '-'}<br>
        Warga: ${p.num_population} org | KK: ${p.num_households}
        <div class="mt-2">
          <a class="btn btn-sm btn-primary" href="${`{{ url('/data-rt') }}/${p.rt_code}`}">Detail</a>
        </div>
      </div>
    `;
    marker.bindPopup(popup);
  });

  if (points.length > 1) {
    const group = L.featureGroup(points.map(p => L.marker([p.lat, p.lng])));
    map.fitBounds(group.getBounds().pad(0.2));
  }

  // Mobile responsive map handler
  function handleMapResize() {
    setTimeout(() => {
      map.invalidateSize();
    }, 250);
  }

  // Listen for orientation changes and window resize
  window.addEventListener('orientationchange', handleMapResize);
  window.addEventListener('resize', handleMapResize);

  // Initial resize check for mobile
  if (window.innerWidth <= 991) {
    handleMapResize();
  }
</script>
@endpush

@push('styles')
<style>
  #map .leaflet-popup-content-wrapper {
    border-radius: .5rem;
  }
  
  /* Custom styles untuk form search */
  .input-group-text {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-right: none;
  }
  
  .form-control:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
  }
  
  /* Custom scrollbar untuk daftar RT */
  .card-body::-webkit-scrollbar {
    width: 8px;
  }
  
  .card-body::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
  }
  
  .card-body::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 4px;
  }
  
  .card-body::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
  }
  
  /* Hover effect untuk list items */
  .list-group-item:hover {
    background-color: #f8f9fa !important;
    transform: translateY(-1px);
    transition: all 0.2s ease;
  }
  
  /* Animation untuk search form */
  .card {
    transition: all 0.3s ease;
  }
  
  .card:hover {
    transform: translateY(-2px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
  }
  
  /* Mobile-First Responsive Design */
  
  /* Mobile Search Form Optimizations */
  .mobile-search-form {
    display: flex;
    flex-direction: column;
    gap: 1rem;
  }
  
  @media (min-width: 768px) {
    .mobile-search-form {
      flex-direction: row;
      align-items: center;
      gap: 1.5rem;
    }
  }
  
  /* Mobile Map Adjustments */
  .mobile-map {
    height: 280px;
    border-radius: 0;
  }
  
  @media (min-width: 576px) {
    .mobile-map {
      height: 350px;
    }
  }
  
  @media (min-width: 992px) {
    .mobile-map {
      height: 520px;
    }
  }
  
  /* Mobile List Optimizations */
  .mobile-rt-list {
    max-height: 350px;
  }
  
  @media (min-width: 576px) {
    .mobile-rt-list {
      max-height: 400px;
    }
  }
  
  @media (min-width: 992px) {
    .mobile-rt-list {
      max-height: 500px;
    }
  }
  
  /* Mobile Header Optimizations */
  .mobile-title {
    font-size: 1.8rem;
    line-height: 1.2;
    margin-bottom: 0.5rem;
  }
  
  .mobile-subtitle {
    font-size: 1rem;
    opacity: 0.9;
  }
  
  @media (min-width: 576px) {
    .mobile-title {
      font-size: 2.2rem;
    }
    
    .mobile-subtitle {
      font-size: 1.125rem;
    }
  }
  
  @media (min-width: 768px) {
    .mobile-title {
      font-size: 2.5rem;
    }
    
    .mobile-subtitle {
      font-size: 1.25rem;
    }
  }
  
  /* Mobile Typography & Spacing */
  @media (max-width: 575px) {
    .card-body {
      padding: 1rem !important;
    }
    
    .card-header {
      padding: 0.75rem 1rem !important;
    }
    
    .card-header h5 {
      font-size: 1rem;
      margin-bottom: 0;
    }
    
    .list-group-item {
      padding: 0.75rem 1rem;
    }
    
    .btn {
      padding: 0.5rem 1rem;
      font-size: 0.9rem;
    }
    
    /* Hide text labels on very small screens */
    .btn .d-none {
      display: none !important;
    }
    
    /* Stack pagination on mobile */
    .pagination {
      flex-wrap: wrap;
      justify-content: center;
    }
    
    .page-link {
      padding: 0.375rem 0.75rem;
      font-size: 0.875rem;
    }
  }
  
  /* Tablet Portrait */
  @media (min-width: 576px) and (max-width: 767px) {
    .mobile-map {
      border-radius: 0.375rem;
    }
    
    .card {
      margin-bottom: 1rem;
    }
  }
  
  /* Touch-friendly improvements */
  @media (max-width: 991px) {
    .list-group-item {
      min-height: 60px;
      display: flex;
      align-items: center;
    }
    
    .card:hover {
      transform: none; /* Disable hover animations on mobile */
    }
    
    .list-group-item:hover {
      transform: none;
    }
    
    /* Larger touch targets */
    .btn {
      min-height: 44px;
    }
  }
  
  /* Scrollbar improvements for mobile */
  @media (max-width: 991px) {
    .mobile-rt-list::-webkit-scrollbar {
      width: 4px;
    }
    
    .mobile-rt-list::-webkit-scrollbar-thumb {
      background: #dee2e6;
      border-radius: 2px;
    }
  }
</style>
@endpush



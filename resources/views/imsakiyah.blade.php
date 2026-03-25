@extends('layouts.app')

@section('content')

<!-- 🌙 CAROUSEL -->
<div id="carouselRamadhan" class="carousel slide mb-4" data-bs-ride="carousel">

    <div class="carousel-inner shadow">

        <div class="carousel-item active">
            <img src="{{ asset('images/banner1.jpg') }}" class="d-block w-100 img-carousel">
            <div class="carousel-caption">
                <h3>Selamat Menjalankan Ibadah Puasa</h3>
                <p>Semoga Ramadhan penuh berkah</p>
            </div>
        </div>

        <div class="carousel-item">
            <img src="{{ asset('images/banner2.jpg') }}" class="d-block w-100 img-carousel">
            <div class="carousel-caption">
                <h3>Jadwal Imsakiyah</h3>
                <p>Pantau waktu ibadah dengan mudah</p>
            </div>
        </div>

        <div class="carousel-item">
            <img src="{{ asset('images/banner3.jpg') }}" class="d-block w-100 img-carousel">
            <div class="carousel-caption">
                <h3>Ramadhan Kareem</h3>
                <p>Waktu terbaik untuk meningkatkan ibadah</p>
            </div>
        </div>

    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#carouselRamadhan" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#carouselRamadhan" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>

</div>

<!-- 🕌 TITLE -->
<h1 class="text-center fw-bold">{{ $title }}</h1>
<p class="text-center text-muted mb-4">{{ $subtitle }}</p>

<!-- 📍 DROPDOWN -->
<form method="GET">
    <div class="row mb-4 justify-content-center">
        <div class="col-md-6">
            <select name="kota" class="form-select shadow-sm">
                <option {{ request('kota') == 'Kota Bandung' ? 'selected' : '' }}>Kota Bandung</option>
                <option {{ request('kota') == 'Kota Bogor' ? 'selected' : '' }}>Kota Bogor</option>
                <option {{ request('kota') == 'Kota Bekasi' ? 'selected' : '' }}>Kota Bekasi</option>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-success w-100 shadow-sm">Tampilkan</button>
        </div>
    </div>
</form>

<!-- ⏳ COUNTDOWN -->
<div class="text-center mb-4">
    <h5 class="text-secondary">Waktu Menuju Imsak</h5>
    <h4 id="countdown" class="text-danger fw-bold"></h4>
</div>

<!-- 📊 TABEL -->
<div class="table-responsive">
<table class="table table-bordered table-striped text-center shadow-sm">

    <thead class="table-success">
        <tr>
            <th>Tanggal</th>
            <th>Imsak</th>
            <th>Subuh</th>
            <th>Dzuhur</th>
            <th>Ashar</th>
            <th>Maghrib</th>
            <th>Isya</th>
        </tr>
    </thead>

    <tbody>
    @forelse($jadwal as $index => $item)
    <tr class="{{ $index == 0 ? 'table-warning' : '' }}">
        <td>{{ $item['tanggal'] ?? '-' }}</td>
        <td>{{ $item['imsak'] ?? '-' }}</td>
        <td>{{ $item['subuh'] ?? '-' }}</td>
        <td>{{ $item['dzuhur'] ?? '-' }}</td>
        <td>{{ $item['ashar'] ?? '-' }}</td>
        <td class="text-success fw-bold">{{ $item['maghrib'] ?? '-' }}</td>
        <td>{{ $item['isya'] ?? '-' }}</td>
    </tr>
    @empty
    <tr>
        <td colspan="7" class="text-muted">Data tidak tersedia</td>
    </tr>
    @endforelse
    </tbody>

</table>
</div>

<!-- ⚡ COUNTDOWN SCRIPT -->
<script>
function countdown(targetTime) {
    setInterval(() => {
        let now = new Date();
        let target = new Date();
        let [h, m] = targetTime.split(':');
        target.setHours(h, m);

        let diff = target - now;

        if (diff < 0) {
            document.getElementById("countdown").innerHTML = "Waktu imsak telah lewat";
            return;
        }

        let jam = Math.floor(diff / 3600000);
        let menit = Math.floor((diff % 3600000) / 60000);

        document.getElementById("countdown").innerHTML =
            jam + " jam " + menit + " menit";
    }, 1000);
}

// sementara default (bisa nanti ambil dari API)
countdown("04:30");
</script>

@endsection
@extends('halaman.app')
@section('title', 'Dashboard — Alamku')
@section('styles')
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
* { font-family: 'Poppins', sans-serif; }

.dashboard-hero {
    background:
        linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)),
        url('https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1400&q=80');
    background-size: cover;
    background-position: center 30%;
    padding: 80px 20px 120px;
    text-align: center;
    position: relative;
}
.dashboard-hero::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 50px;
    background: #f4f7f2;
    border-radius: 40px 40px 0 0;
}
.hero-title { font-size: clamp(1.8rem, 4vw, 2.6rem); color: #fff; font-weight: 700; margin-bottom: 8px; }
.hero-title span { color: #1aff9c; }
.hero-sub { color: rgba(255,255,255,0.85); font-size: 0.95rem; margin-bottom: 28px; }

.hero-search-form { display: flex; max-width: 480px; margin: 0 auto; position: relative; z-index: 2; }
.hero-search-form input {
    flex: 1;
    padding: 14px 20px;
    border-radius: 50px 0 0 50px;
    border: none;
    font-size: 0.9rem;
    outline: none;
    box-shadow: 0 4px 20px rgba(0,0,0,0.2);
}
.hero-search-form button {
    padding: 14px 24px;
    background: #2d5a1b;
    color: white;
    border: none;
    border-radius: 0 50px 50px 0;
    font-size: 0.9rem;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s;
}
.hero-search-form button:hover { background: #1e3f12; }

.stats-bar {
    display: flex;
    justify-content: center;
    gap: 40px;
    background: white;
    padding: 18px 30px;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    margin: -20px auto 32px;
    max-width: 600px;
    position: relative;
    z-index: 2;
}
.stat-item { text-align: center; }
.stat-num { font-size: 1.6rem; font-weight: 700; color: #2d5a1b; }
.stat-label { font-size: 0.72rem; color: #7a8c7b; }

.dashboard-body {
    max-width: 1100px;
    margin: auto;
    padding: 0 20px 60px;
    background: #f4f7f2;
}

.section-title {
    font-size: 1.2rem;
    font-weight: 700;
    color: #1e3f12;
    margin-bottom: 16px;
}
.section-title span { color: #4CAF50; }

.dest-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
}

.dest-card {
    position: relative;
    height: 240px;
    border-radius: 18px;
    overflow: hidden;
    cursor: pointer;
    transition: 0.3s;
}
.dest-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.2);
}
.dest-img-full img {
    width: 100%; height: 100%;
    object-fit: cover;
    transition: 0.5s;
}
.dest-card:hover img { transform: scale(1.08); }
.dest-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.8), rgba(0,0,0,0.1));
}
.dest-badge {
    position: absolute;
    top: 12px; left: 12px;
    background: rgba(255,255,255,0.92);
    color: #2d5a1b;
    font-size: 0.7rem;
    padding: 4px 12px;
    border-radius: 100px;
    font-weight: 600;
}
.dest-content {
    position: absolute;
    bottom: 16px; left: 16px; right: 16px;
    color: white;
}
.dest-content h3 { margin: 0; font-size: 1.1rem; }
.dest-meta { font-size: 0.78rem; opacity: 0.85; margin-top: 3px; }
.dest-rating { color: #ffd166; font-weight: 600; margin-top: 5px; font-size: 0.85rem; }

.cta-section {
    margin-top: 40px;
    background: linear-gradient(135deg, #2d5a1b, #4a8c35);
    padding: 28px 32px;
    border-radius: 18px;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
}
.cta-section h3 { margin: 0 0 4px; font-size: 1.1rem; }
.cta-section p { margin: 0; opacity: 0.85; font-size: 0.85rem; }
.btn-primary {
    background: white;
    color: #2d5a1b;
    padding: 11px 24px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    transition: 0.2s;
    white-space: nowrap;
}
.btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,0.2); }
</style>
@endsection

@section('content')

<div class="dashboard-hero">
    <h1 class="hero-title">Halo, <span>{{ $username }}</span> 👋</h1>
    <p class="hero-sub">Temukan keindahan alam terbaik Indonesia 🌿</p>

    <form action="{{ route('pengelolaan') }}" method="GET" class="hero-search-form">
        <input type="text" name="search" placeholder="🔍 Cari pantai, gunung, air terjun...">
        <button type="submit">Cari</button>
    </form>
</div>

<div class="dashboard-body">

    <div class="stats-bar">
        <div class="stat-item">
            <div class="stat-num">{{ $totalDestinasi }}</div>
            <div class="stat-label">Destinasi</div>
        </div>
        <div class="stat-item">
            <div class="stat-num">{{ $totalProvinsi }}</div>
            <div class="stat-label">Provinsi</div>
        </div>
        <div class="stat-item">
            <div class="stat-num">{{ $totalKategori }}</div>
            <div class="stat-label">Kategori</div>
        </div>
    </div>

    <p class="section-title">✨ Destinasi <span>Unggulan</span></p>

    <div class="dest-grid">
        @foreach($destinasiUnggulan as $item)
        <div class="dest-card">
            <div class="dest-img-full">
                <img src="{{ $item['gambar'] }}" alt="{{ $item['nama'] }}" loading="lazy">
            </div>
            <div class="dest-overlay"></div>
            <div class="dest-badge">{{ $item['kategori'] }}</div>
            <div class="dest-content">
                <h3>{{ $item['nama'] }}</h3>
                <div class="dest-meta">📍 {{ $item['lokasi'] }} &bull; {{ $item['biaya'] }}</div>
                <div class="dest-rating">★ {{ $item['rating'] }}</div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="cta-section">
        <div>
            <h3>Jelajahi {{ $totalDestinasi }} Destinasi Alam Indonesia</h3>
            <p>Dari Sabang sampai Merauke, temukan keindahan nusantara</p>
        </div>
        <a href="{{ route('pengelolaan') }}" class="btn-primary">Lihat Semua →</a>
    </div>

</div>

@endsection

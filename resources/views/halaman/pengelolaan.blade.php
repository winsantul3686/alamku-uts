@extends('halaman.app')
@section('title', 'Destinasi — Alamku')
@section('styles')
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
* { font-family: 'Poppins', sans-serif; }

.page-header {
    background: linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)),
        url('https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1400&q=80');
    background-size: cover; background-position: center;
    padding: 60px 20px 100px;
    text-align: center; position: relative;
}
.page-header::after {
    content: ''; position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 40px; background: #f4f7f2;
    border-radius: 40px 40px 0 0;
}
.page-header h1 { color: #fff; font-size: 2rem; margin-bottom: 6px; }
.page-header p { color: rgba(255,255,255,0.85); font-size: 0.9rem; }

.pengelolaan-body {
    max-width: 1100px;
    margin: auto;
    padding: 20px 20px 60px;
    background: #f4f7f2;
}


.toolbar {
    display: flex;
    gap: 12px;
    margin-bottom: 20px;
    flex-wrap: wrap;
    align-items: center;
}
.search-box {
    display: flex;
    align-items: center;
    gap: 8px;
    background: white;
    border: 1px solid #dde7db;
    border-radius: 12px;
    padding: 10px 16px;
    flex: 1;
    min-width: 200px;
    transition: 0.2s;
}
.search-box:focus-within {
    border-color: #4CAF50;
    box-shadow: 0 0 0 3px rgba(76,175,80,0.12);
}
.search-box input {
    border: none; outline: none;
    font-size: 0.88rem; width: 100%;
    background: transparent;
}
.search-box button {
    background: #2d5a1b; color: white;
    border: none; border-radius: 8px;
    padding: 6px 14px; font-size: 0.82rem;
    cursor: pointer; white-space: nowrap;
    transition: 0.2s;
}
.search-box button:hover { background: #1e3f12; }

.filter-bar { display: flex; gap: 8px; flex-wrap: wrap; }
.filter-btn {
    padding: 8px 16px;
    border-radius: 20px;
    border: 1px solid #d4e8cc;
    background: white;
    color: #5a7050;
    font-size: 0.8rem;
    font-weight: 500;
    cursor: pointer;
    transition: 0.2s;
    text-decoration: none;
}
.filter-btn:hover, .filter-btn.active {
    background: #2d5a1b;
    color: white;
    border-color: #2d5a1b;
}

.result-info {
    font-size: 0.82rem;
    color: #7a8c7b;
    margin-bottom: 16px;
}
.result-info strong { color: #2d5a1b; }

.dest-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 18px;
}
.dest-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 3px 15px rgba(0,0,0,0.06);
    transition: 0.25s;
}
.dest-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 35px rgba(0,0,0,0.12);
}
.dest-card-img {
    height: 170px;
    overflow: hidden;
    position: relative;
}
.dest-card-img img {
    width: 100%; height: 100%;
    object-fit: cover;
    transition: 0.4s;
}
.dest-card:hover .dest-card-img img { transform: scale(1.06); }
.dest-card-badge {
    position: absolute;
    top: 10px; left: 10px;
    background: rgba(255,255,255,0.93);
    color: #2d5a1b;
    font-size: 0.68rem;
    padding: 4px 10px;
    border-radius: 100px;
    font-weight: 600;
}
.dest-card-body { padding: 14px 16px 16px; }
.dest-card-body h3 { margin: 0 0 4px; font-size: 0.98rem; color: #1e3f12; }
.dest-card-desc { font-size: 0.78rem; color: #7a8c7b; margin-bottom: 10px; line-height: 1.5; }
.dest-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.78rem;
}
.dest-lokasi { color: #6a8a60; }
.dest-biaya { font-weight: 700; color: #2d5a1b; }
.dest-rating {
    background: #fff7e6; color: #d98c00;
    padding: 3px 8px; border-radius: 20px;
    font-weight: 700; font-size: 0.78rem;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #7a8c7b;
}
.empty-state .icon { font-size: 3rem; margin-bottom: 12px; }
.empty-state h3 { margin: 0 0 8px; color: #3d5c2d; }
.empty-state a {
    display: inline-block;
    margin-top: 14px;
    padding: 10px 22px;
    background: #2d5a1b;
    color: white;
    border-radius: 10px;
    text-decoration: none;
    font-size: 0.88rem;
}
</style>
@endsection

@section('content')

<div class="page-header">
    <h1>Destinasi Wisata</h1>
    <p>Jelajahi keindahan alam Indonesia dari Sabang sampai Merauke</p>
</div>

<div class="pengelolaan-body">

    <div class="toolbar">
        <form action="{{ route('pengelolaan') }}" method="GET" class="search-box">
            @if($kategori && $kategori !== 'Semua')
                <input type="hidden" name="kategori" value="{{ $kategori }}">
            @endif
            <span>🔍</span>
            <input
                type="text"
                name="search"
                placeholder="Cari nama, lokasi, atau kategori..."
                value="{{ $search }}"
                autocomplete="off"
            >
            <button type="submit">Cari</button>
        </form>
    </div>

    <div class="filter-bar" style="margin-bottom:16px;">
        @php
            $kategoriList = ['Semua','Gunung','Pantai','Air Terjun','Hutan','Danau'];
        @endphp
        @foreach($kategoriList as $kat)
            <a
                href="{{ route('pengelolaan', array_filter(['search'=>$search, 'kategori'=>$kat==='Semua'?null:$kat])) }}"
                class="filter-btn {{ $kategori === $kat || ($kat==='Semua' && ($kategori==='' || $kategori==='Semua')) ? 'active' : '' }}"
            >{{ $kat }}</a>
        @endforeach
    </div>

    @if($search || ($kategori && $kategori !== 'Semua'))
    <div class="result-info">
        Ditemukan <strong>{{ count($destinasi) }}</strong> destinasi
        @if($search) untuk "<strong>{{ $search }}</strong>"@endif
        @if($kategori && $kategori !== 'Semua') dalam kategori <strong>{{ $kategori }}</strong>@endif
        &nbsp;—&nbsp;
        <a href="{{ route('pengelolaan') }}" style="color:#d32f2f;text-decoration:none;">✕ Reset</a>
    </div>
    @else
    <div class="result-info">Menampilkan <strong>{{ count($destinasi) }}</strong> destinasi wisata alam Indonesia</div>
    @endif

    @if(count($destinasi) > 0)
    <div class="dest-grid">
        @foreach($destinasi as $item)
        <div class="dest-card">
            <div class="dest-card-img">
                <img src="{{ $item['gambar'] }}" alt="{{ $item['nama'] }}" loading="lazy">
                <span class="dest-card-badge">{{ $item['kategori'] }}</span>
            </div>
            <div class="dest-card-body">
                <h3>{{ $item['nama'] }}</h3>
                <p class="dest-card-desc">{{ $item['deskripsi'] }}</p>
                <div class="dest-card-footer">
                    <span class="dest-lokasi">📍 {{ $item['lokasi'] }}</span>
                    <span class="dest-biaya">{{ $item['biaya'] }}</span>
                    <span class="dest-rating">★ {{ $item['rating'] }}</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="empty-state">
        <div class="icon">🔭</div>
        <h3>Destinasi tidak ditemukan</h3>
        <p>Coba kata kunci lain atau reset filter pencarian</p>
        <a href="{{ route('pengelolaan') }}">Tampilkan Semua</a>
    </div>
    @endif

</div>

@endsection

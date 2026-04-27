@extends('halaman.app')

@section('title', 'Profil — Alamku')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

    * { font-family: 'Poppins', sans-serif; box-sizing: border-box; }

    .pf-wrap {
        background: #f4f7f2;
        min-height: 100vh;
        padding-bottom: 64px;
    }

    .pf-hero {
        background: linear-gradient(135deg, #1a3a0f 0%, #2d5a1b 60%, #3d7028 100%);
        padding: 64px 32px 100px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .pf-hero::before {
        content: '';
        position: absolute;
        width: 500px; height: 500px;
        background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 70%);
        top: -150px; right: -80px;
        border-radius: 50%;
        pointer-events: none;
    }
    .pf-hero::after {
        content: '';
        position: absolute;
        bottom: 0; left: 0; right: 0;
        height: 40px;
        background: #f4f7f2;
        border-radius: 40px 40px 0 0;
    }
    .pf-hero-content {
        position: relative;
        z-index: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .pf-avatar {
        width: 80px; height: 80px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3a8c48, #5fd67a);
        border: 3px solid rgba(255,255,255,0.25);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        font-weight: 700;
        color: #fff;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 16px;
        flex-shrink: 0;
    }
    .pf-name {
        font-size: clamp(1.6rem, 4vw, 2.2rem);
        font-weight: 700;
        color: #fff;
        margin: 0 0 6px;
        letter-spacing: -0.02em;
        line-height: 1.2;
    }
    .pf-name span { color: #a8d98a; }
    .pf-role {
        font-size: 0.85rem;
        color: rgba(255,255,255,0.6);
        font-weight: 300;
        margin-bottom: 16px;
    }
    .pf-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(74,222,128,0.15);
        border: 1px solid rgba(74,222,128,0.35);
        border-radius: 100px;
        padding: 5px 14px;
        font-size: 0.73rem;
        font-weight: 600;
        color: #86efac;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }
    .pf-status-dot {
        width: 6px; height: 6px;
        background: #4ade80;
        border-radius: 50%;
    }

    .pf-body {80px;
        margin: 0 auto;
        padding: 32px 24px 0;
    }


    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin-bottom: 20px;
    }
    .stat-card {
        background: #fff;
        border-radius: 18px;
        padding: 24px 16px;
        text-align: center;
        border: 1px solid #e4ede0;
        position: relative;
        overflow: hidden;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, #4a8c35, #7ab85a);
        border-radius: 18px 18px 0 0;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 28px rgba(20,50,15,0.09);
    }
    .stat-icon {
        font-size: 1.4rem;
        margin-bottom: 10px;
        display: block;
    }
    .stat-number {
        font-size: 1.8rem;
        font-weight: 700;
        color: #2d5a1b;
        line-height: 1;
        margin-bottom: 6px;
        letter-spacing: -0.03em;
    }
    .stat-label {
        font-size: 0.72rem;
        font-weight: 500;
        color: #8fa882;
        letter-spacing: 0.02em;
    }

    .info-card {
        background: #fff;
        border-radius: 20px;
        border: 1px solid #e4ede0;
        overflow: hidden;
        margin-bottom: 16px;
    }
    .info-card-header {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 16px 22px;
        border-bottom: 1px solid #f0f4ee;
    }
    .info-card-icon {
        width: 32px; height: 32px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        flex-shrink: 0;
    }
    .icon-green { background: #dcfce7; }
    .icon-blue  { background: #dbeafe; }
    .info-card-title {
        font-size: 0.9rem;
        font-weight: 600;
        color: #1a2e15;
        letter-spacing: -0.01em;
    }
    .info-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 22px;
        border-bottom: 1px solid #f4f7f2;
        transition: background 0.15s;
        gap: 16px;
    }
    .info-row:last-child { border-bottom: none; }
    .info-row:hover { background: #fafcf8; }
    .info-label {
        font-size: 0.8rem;
        font-weight: 400;
        color: #8fa882;
    }
    .info-value {
        font-size: 0.85rem;
        font-weight: 600;
        color: #1a2e15;
        text-align: right;
    }
    .badge-active {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 12px;
        background: #dcfce7;
        color: #166534;
        border-radius: 100px;
        font-size: 0.72rem;
        font-weight: 600;
    }
    .badge-active-dot {
        width: 6px; height: 6px;
        background: #16a34a;
        border-radius: 50%;
    }

    @media (max-width: 540px) {
        .stats-grid { grid-template-columns: 1fr; }
        .pf-hero { padding: 48px 24px 88px; }
    }
</style>
@endsection

@section('content')
<div class="pf-wrap">

    {{-- HERO --}}
    <div class="pf-hero">
        <div class="pf-hero-content">
            @php $initials = strtoupper(substr($username, 0, 2)); @endphp
            <div class="pf-avatar">{{ $initials }}</div>
            <h1 class="pf-name"><span>{{ $username }}</span></h1>
            <p class="pf-role">Penjelajah Alam Nusantara</p>
            <div class="pf-status">
                <span class="pf-status-dot"></span> Member Aktif
            </div>
        </div>
    </div>

    {{-- BODY --}}
    <div class="pf-body">

        {{-- STATS --}}
        <div class="stats-grid">
            @foreach($stats as $stat)
            <div class="stat-card">
                <span class="stat-icon">
                    @if($loop->index === 0) 🗺️
                    @elseif($loop->index === 1) 📍
                    @else ✍️
                    @endif
                </span>
                <div class="stat-number">{{ $stat['nilai'] }}</div>
                <div class="stat-label">{{ $stat['label'] }}</div>
            </div>
            @endforeach
        </div>

        {{-- INFO AKUN --}}
        <div class="info-card">
            <div class="info-card-header">
                <div class="info-card-icon icon-green">👤</div>
                <div class="info-card-title">Informasi Akun</div>
            </div>
            <div class="info-row">
                <span class="info-label">Username</span>
                <span class="info-value">{{ $username }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Status</span>
                <span class="badge-active">
                    <span class="badge-active-dot"></span> Aktif
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Bergabung Sejak</span>
                <span class="info-value">Januari 2025</span>
            </div>
            <div class="info-row">
                <span class="info-label">Favorit Kategori</span>
                <span class="info-value">🏔️ Gunung</span>
            </div>
        </div>

        {{-- AKTIVITAS --}}
        <div class="info-card">
            <div class="info-card-header">
                <div class="info-card-icon icon-blue">⚡</div>
                <div class="info-card-title">Aktivitas Terakhir</div>
            </div>
            <div class="info-row">
                <span class="info-label">Destinasi Terakhir Dilihat</span>
                <span class="info-value">Gunung Rinjani</span>
            </div>
            <div class="info-row">
                <span class="info-label">Ulasan Terbaru</span>
                <span class="info-value">Air Terjun Tumpak Sewu</span>
            </div>
            <div class="info-row">
                <span class="info-label">Destinasi Disimpan</span>
                <span class="info-value">8 destinasi</span>
            </div>
        </div>

    </div>
</div>
@endsection
@extends('halaman.app')

@section('title', 'Masuk — Alamku')

@section('styles')
<style>
    body {
        background: #f4f7f3;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        font-family: 'Inter', sans-serif;
    }

    .login-page {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        background: linear-gradient(135deg, #eef5ec, #e4efe7);
        position: relative;
        overflow: hidden;
    }

    .login-page::before {
        content: '';
        position: absolute;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(76,175,80,0.15), transparent 70%);
        top: -150px;
        right: -150px;
        filter: blur(40px);
    }

    .login-page::after {
        content: '';
        position: absolute;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(129,199,132,0.12), transparent 70%);
        bottom: -120px;
        left: -120px;
        filter: blur(40px);
    }

    .login-card {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(16px);
        border-radius: 20px;
        padding: 44px 38px;
        width: 100%;
        max-width: 400px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.08);
        border: 1px solid rgba(255,255,255,0.3);
        animation: fadeUp 0.6s ease;
        position: relative;
        z-index: 2;
    }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(30px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .login-logo {
        text-align: center;
        margin-bottom: 28px;
    }

    .login-logo .icon {
        font-size: 2.5rem;
        margin-bottom: 6px;
        display: block;
    }

    .login-logo h1 {
        font-family: 'Poppins', sans-serif;
        font-size: 1.8rem;
        font-weight: 600;
        color: #263238;
        margin: 0;
    }

    .login-logo p {
        font-size: 0.85rem;
        color: #7a8c7b;
        margin-top: 4px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        font-size: 0.75rem;
        font-weight: 600;
        color: #5f6f60;
        margin-bottom: 6px;
        letter-spacing: 0.05em;
        text-transform: uppercase;
    }

    .form-group input {
        width: 100%;
        padding: 12px 14px;
        border-radius: 10px;
        border: 1px solid #dde7db;
        background: rgba(255,255,255,0.8);
        font-size: 0.9rem;
        transition: all 0.2s ease;
        outline: none;
    }

    .form-group input:focus {
        border-color: #4CAF50;
        box-shadow: 0 0 0 3px rgba(76,175,80,0.15);
        background: #fff;
    }

    .btn-login {
        width: 100%;
        padding: 13px;
        border-radius: 12px;
        border: none;
        background: linear-gradient(135deg, #4CAF50, #66bb6a);
        color: #fff;
        font-weight: 500;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.25s ease;
        margin-top: 10px;
    }

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(76,175,80,0.25);
    }

    .btn-login:active {
        transform: scale(0.98);
    }

</style>
@endsection

@section('content')
<div class="login-page">
    <div class="login-card">
        <div class="login-logo">
            <h1>Alamku</h1>
            <p>Eksplorasi alam dengan nuansa modern</p>
        </div>

        <form action="{{ route('proses.login') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Masukkan username" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn-login">
                Masuk & Jelajahi →
            </button>
        </form>
    </div>
</div>
@endsection
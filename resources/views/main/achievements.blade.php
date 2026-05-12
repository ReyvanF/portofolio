@extends('layouts.main')

@section('content')
<div class="achievement-container">
    <div class="achievement-header">
        <div class="badge">🏆 Pencapaian</div>
        <h1 class="page-title"><span>Sertifikat</span> Saya</h1>
        <p class="page-subtitle">
            Beberapa sertifikat dan pencapaian yang telah saya raih. <br> Klik untuk melihat sertifkat nya
        </p>
    </div>

    <div class="achievement-grid">

        <!-- Sertifikat 1 -->
        <a href="/images/cert2.jpeg" target="_blank" class="card-link">
            <div class="achievement-card">
                <div class="achievement-icon">
                    <i class="fas fa-award"></i>
                </div>

                <h3>Peringkat 2 Kelas</h3>

                <p>
                    Sertifikat penghargaan sebagai peringkat 2 di kelas X-PPLG.
                </p>

                <span class="achievement-date">
                    2024
                </span>
            </div>
        </a>

        <!-- Sertifikat 2 -->
        <a href="/images/cert1.jpeg" target="_blank" class="card-link">
            <div class="achievement-card">
                <div class="achievement-icon">
                    <i class="fas fa-certificate"></i>
                </div>

                <h3>Database Foundations - Oracle Academy</h3>

                <p>
                    Menyelesaikan pelatihan database foundations dari Oracle Academy.
                </p>

                <span class="achievement-date">
                    2026
                </span>
            </div>
        </a>

    </div>
</div>

<style>
    .achievement-container {
        max-width: 1100px;
        margin: 0 auto;
        padding: 1rem 0;
    }

    .achievement-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .badge {
        display: inline-block;
        padding: 0.5rem 1.2rem;
        background: rgba(156, 39, 176, 0.15);
        border: 1px solid rgba(156, 39, 176, 0.4);
        border-radius: 50px;
        font-size: 0.8rem;
        color: #ce93d8;
        margin-bottom: 1rem;
    }

    .page-title {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .page-title span {
        background: linear-gradient(135deg, #e1bee7, #ba68c8);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .page-subtitle {
        color: #b39ddb;
        font-size: 1.1rem;
    }

    .achievement-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
    }

    .card-link {
        text-decoration: none;
        color: inherit;
    }

    .achievement-card {
        background: rgba(30, 15, 45, 0.5);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(156, 39, 176, 0.2);
        border-radius: 24px;
        padding: 2rem 1.5rem;
        transition: all 0.3s ease;
        height: 100%;
        position: relative;
        overflow: hidden;
    }

    .achievement-card:hover {
        transform: translateY(-8px);
        border-color: rgba(156, 39, 176, 0.5);
        background: rgba(30, 15, 45, 0.7);
        box-shadow: 0 20px 30px rgba(106, 27, 154, 0.3);
    }

    .achievement-icon {
        width: 70px;
        height: 70px;
        border-radius: 20px;
        background: rgba(156, 39, 176, 0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.5rem;
        border: 1px solid rgba(156, 39, 176, 0.3);
    }

    .achievement-icon i {
        font-size: 2rem;
        color: #ce93d8;
    }

    .achievement-card h3 {
        font-size: 1.4rem;
        color: white;
        margin-bottom: 0.8rem;
    }

    .achievement-card p {
        color: #b39ddb;
        font-size: 0.95rem;
        line-height: 1.7;
        margin-bottom: 1.5rem;
    }

    .achievement-date {
        display: inline-block;
        padding: 0.4rem 1rem;
        border-radius: 50px;
        background: rgba(156, 39, 176, 0.15);
        border: 1px solid rgba(156, 39, 176, 0.3);
        color: #ce93d8;
        font-size: 0.8rem;
    }

    @media (max-width: 640px) {
        .page-title {
            font-size: 2rem;
        }

        .achievement-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection
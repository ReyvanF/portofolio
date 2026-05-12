@extends('layouts.main')

@section('content')
<div class="contact-container">
    <div class="contact-header">
        <div class="badge">📬 Hubungi Saya</div>
        <h1 class="page-title"><span>Kontak</span> Saya</h1>
        <p class="page-subtitle">Silakan hubungi saya melalui media di bawah ini.</p>
    </div>

    <div class="contact-info">

        <a href="mailto:reyvanff1174@gmail.com" class="card-link">
            <div class="info-card">
                <div class="info-icon"><i class="fas fa-envelope"></i></div>
                <h3>Email</h3>
                <p>reyvanff1174@gmail.com</p>
            </div>
        </a>

        <a href="https://github.com/reyvanf" target="_blank" class="card-link">
            <div class="info-card">
                <div class="info-icon"><i class="fab fa-github"></i></div>
                <h3>GitHub</h3>
                <p>github.com/reyvanf</p>
            </div>
        </a>

        <a href="https://instagram.com/reyvanf1" target="_blank" class="card-link">
            <div class="info-card">
                <div class="info-icon"><i class="fab fa-instagram"></i></div>
                <h3>Instagram</h3>
                <p>@reyvanf1</p>
            </div>
        </a>

        <a href="https://wa.me/6281348247266" target="_blank" class="card-link">
            <div class="info-card">
                <div class="info-icon"><i class="fab fa-whatsapp"></i></div>
                <h3>WhatsApp</h3>
                <p>+62 813-4824-7266</p>
            </div>
        </a>

    </div>
</div>

<style>
    .contact-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 1rem 0;
    }

    .contact-header {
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

    .contact-info {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 2rem;
        margin-bottom: 3rem;
    }

    .info-card {
        background: rgba(30, 15, 45, 0.5);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(156, 39, 176, 0.2);
        border-radius: 24px;
        padding: 2rem 1.5rem;
        text-align: center;
        transition: all 0.3s ease;
    }

    .info-card:hover {
        transform: translateY(-8px);
        border-color: rgba(156, 39, 176, 0.5);
        background: rgba(30, 15, 45, 0.7);
        box-shadow: 0 20px 30px rgba(106, 27, 154, 0.3);
    }

    .info-icon {
        font-size: 2.5rem;
        color: #ba68c8;
        margin-bottom: 1rem;
    }

    .info-card h3 {
        font-size: 1.3rem;
        margin-bottom: 0.5rem;
        color: white;
    }

    .info-card p {
        color: #b39ddb;
        font-size: 0.9rem;
        word-break: break-word;
    }

    .social-footer {
        text-align: center;
        padding-top: 2rem;
        border-top: 1px solid rgba(156, 39, 176, 0.2);
    }

    .social-footer p {
        color: #b39ddb;
        margin-bottom: 1rem;
    }

    .social-links {
        display: flex;
        justify-content: center;
        gap: 1.5rem;
    }

    .social-link {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(156, 39, 176, 0.1);
        border: 1px solid rgba(156, 39, 176, 0.3);
        border-radius: 50%;
        color: #ce93d8;
        font-size: 1.4rem;
        transition: all 0.3s;
    }

    .social-link:hover {
        background: #9c27b0;
        color: white;
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(156, 39, 176, 0.4);
    }

    @media (max-width: 640px) {
        .page-title {
            font-size: 2rem;
        }
        .contact-info {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection
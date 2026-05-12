{{-- resources/views/home.blade.php --}}
@extends('layouts.main')

@section('content')
<div class="hero-section">
    <div class="hero-content">
        <div class="badge">✨ Portfolio ReyvanF</div>
        <h1 class="hero-title">
            YOWZER<br>
            Saya <span>ReyvanF</span><br>
            Fullstack Developer
        </h1>
        <p class="hero-description">
            Saya adalah pengembang web yang berfokus pada menciptakan pengalaman digital yang menarik, 
            responsif, dan berkinerja tinggi.
        </p>
        <div class="hero-buttons">
            <a href="{{ route('about') }}" class="btn-primary">
                Tentang Saya <i class="fas fa-arrow-right"></i>
            </a>
            <a href="{{ route('projects') }}" class="btn-outline">
                Lihat Projek <i class="fas fa-code-branch"></i>
            </a>
        </div>
    </div>
    <div class="hero-image">
        <div class="code-card">
            <div class="code-line"><i class="fas fa-code"></i> <span>&lt;?php</span></div>
            <div class="code-line"><i class="fas fa-user"></i> <span>class ReyvanF {</span></div>
            <div class="code-line" style="margin-left: 20px;"><i class="fas fa-heart"></i> <span>public $skills = ['Laravel', 'Blade', 'Tailwind', 'UI/UX'];</span></div>
            <div class="code-line" style="margin-left: 20px;"><i class="fas fa-bolt"></i> <span>public function create() {</span></div>
            <div class="code-line" style="margin-left: 40px;"><i class="fas fa-magic"></i> <span>return 'HIDUP J';</span></div>
            <div class="code-line" style="margin-left: 20px;"><span>}</span></div>
            <div class="code-line"><span>}</span></div>
            <div class="code-line"><i class="fas fa-code"></i> <span>?&gt;</span></div>
        </div>
    </div>
</div>

<!-- Quick Action Cards -->
<div class="quick-actions">
    <div class="section-title">Jelajahi Lebih Lanjut</div>
    <div class="cards-grid">
        <a href="{{ route('about') }}" class="action-card">
            <div class="card-icon"><i class="fas fa-user-astronaut"></i></div>
            <h3>Tentang Saya</h3>
            <p>Yang mau kenal lebih lanjut bisa kesini aja yaa</p>
            <span class="card-link">Pelajari <i class="fas fa-chevron-right"></i></span>
        </a>
        <a href="{{ route('projects') }}" class="action-card">
            <div class="card-icon"><i class="fas fa-laptop-code"></i></div>
            <h3>Projek Saya</h3>
            <p>Ayo lihat projek yang dikerjakan Reyvan apa aja sih...</p>
            <span class="card-link">Lihat <i class="fas fa-chevron-right"></i></span>
        </a>
        <a href="{{ route('contact') }}" class="action-card">
            <div class="card-icon"><i class="fas fa-paper-plane"></i></div>
            <h3>Kontak</h3>
            <p>Hubungi saya</p>
            <span class="card-link">Hubungi <i class="fas fa-chevron-right"></i></span>
        </a>
        <a href="{{ route('achievements') }}" class="action-card">
            <div class="card-icon"><i class="fas fa-award"></i></div>
            <h3>Pencapaian</h3>
            <p>Ayo lihat pencapaian ReyvanF</p>
            <span class="card-link">Lihat <i class="fas fa-chevron-right"></i></span>
        </a>
    </div>
</div>

<style>
    /* Additional CSS for homepage, extending the existing theme */
    .hero-section {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
        align-items: center;
        margin-bottom: 5rem;
    }

    .badge {
        display: inline-block;
        padding: 0.5rem 1.2rem;
        background: rgba(156, 39, 176, 0.15);
        border: 1px solid rgba(156, 39, 176, 0.4);
        border-radius: 50px;
        font-size: 0.8rem;
        color: #ce93d8;
        margin-bottom: 1.5rem;
        backdrop-filter: blur(4px);
    }

    .hero-title {
        font-size: 3.5rem;
        font-weight: 700;
        line-height: 1.2;
        margin-bottom: 1.5rem;
    }

    .hero-title span {
        background: linear-gradient(135deg, #e1bee7, #ba68c8);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .hero-description {
        font-size: 1.1rem;
        color: #b39ddb;
        margin-bottom: 2rem;
        max-width: 90%;
    }

    .hero-buttons {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.8rem 2rem;
        background: linear-gradient(135deg, #9c27b0, #6a1b9a);
        border-radius: 50px;
        color: white;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s;
        box-shadow: 0 8px 20px rgba(106, 27, 154, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(156, 39, 176, 0.5);
    }

    .btn-outline {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.8rem 2rem;
        background: transparent;
        border: 1.5px solid rgba(156, 39, 176, 0.5);
        border-radius: 50px;
        color: #e4d8f5;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s;
    }

    .btn-outline:hover {
        border-color: #9c27b0;
        background: rgba(156, 39, 176, 0.1);
        transform: translateY(-2px);
    }

    .hero-image .code-card {
        background: rgba(30, 15, 45, 0.6);
        backdrop-filter: blur(10px);
        border-radius: 24px;
        padding: 1.8rem;
        border: 1px solid rgba(156, 39, 176, 0.3);
        font-family: monospace;
        font-size: 0.9rem;
    }

    .code-line {
        display: flex;
        gap: 0.8rem;
        margin-bottom: 0.8rem;
        color: #ce93d8;
    }

    .quick-actions {
        margin: 4rem 0;
        text-align: center;
    }

    .section-title {
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 2rem;
        background: linear-gradient(135deg, #e1bee7, #ce93d8);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
    }

    .action-card {
        background: rgba(30, 15, 45, 0.5);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(156, 39, 176, 0.2);
        border-radius: 28px;
        padding: 2rem;
        text-align: center;
        text-decoration: none;
        transition: all 0.3s;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .action-card:hover {
        transform: translateY(-8px);
        border-color: rgba(156, 39, 176, 0.5);
        box-shadow: 0 20px 30px rgba(106, 27, 154, 0.2);
        background: rgba(30, 15, 45, 0.7);
    }

    .card-icon {
        font-size: 3rem;
        color: #ba68c8;
    }

    .action-card h3 {
        font-size: 1.5rem;
        color: white;
        margin: 0;
    }

    .action-card p {
        color: #b39ddb;
        font-size: 0.9rem;
        line-height: 1.5;
    }

    .card-link {
        color: #ce93d8;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.3rem;
        transition: gap 0.3s;
    }

    .action-card:hover .card-link {
        gap: 0.6rem;
        color: #e1bee7;
    }

    .tech-stack {
        text-align: center;
        margin: 4rem 0;
        padding: 2rem;
        background: rgba(30, 15, 45, 0.3);
        border-radius: 40px;
        backdrop-filter: blur(5px);
    }

    .section-subtitle {
        font-size: 1.2rem;
        color: #b39ddb;
        margin-bottom: 1.5rem;
        letter-spacing: 2px;
    }

    .tech-icons {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 2rem;
    }

    .tech-icons span {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1.2rem;
        background: rgba(156, 39, 176, 0.1);
        border-radius: 50px;
        font-size: 0.9rem;
        color: #ce93d8;
    }

    .tech-icons i {
        font-size: 1.2rem;
    }

    @media (max-width: 992px) {
        .hero-section {
            grid-template-columns: 1fr;
            text-align: center;
            gap: 2rem;
        }
        .hero-description {
            max-width: 100%;
        }
        .hero-buttons {
            justify-content: center;
        }
        .hero-title {
            font-size: 2.5rem;
        }
    }

    @media (max-width: 768px) {
        .cards-grid {
            grid-template-columns: 1fr;
        }
        .tech-icons {
            gap: 1rem;
        }
    }
</style>
@endsection
@extends('layouts.main')

@section('content')
<div class="about-container">
    <!-- Header Section -->
    <div class="about-header">
        <div class="badge">📖 Tentang Saya</div>
        <h1 class="page-title">Kenali <span>ReyvanF</span></h1>
        <p class="page-subtitle">Seorang siswa PPLG yang terus belajar dan beradaptasi</p>
    </div>

    <div class="about-grid">
        <!-- Main Story Card -->
        <div class="story-card">
            <div class="card-icon"><i class="fas fa-user-graduate"></i></div>
            <h2>Perjalanan Saya</h2>
            <p>
                Aku adalah seorang siswa dalam jurusan <strong>PPLG (Pemrograman Perangkat Lunak dan Gim)</strong>. 
                Namaku <strong>Reyvan</strong>, dan nickname ku... <strong class="highlight">ReyvanF</strong>. 
                Awalnya aku tidak memiliki pengalaman dalam dunia perkomputeran dan perkodingan. 
            </p>
            <p>
                Namun, aku memiliki motivasi dari seorang partner yang kutemui. Ia membuat sebuah 
                <strong>Server Minecraft dengan nama Plot Manip</strong>. Aku terkagum dengan skill kodingnya 
                yang dapat memodif addon maupun mod Minecraft menjadi sesuatu yang lebih unik dari originalnya. 
                <strong>Itulah mengapa aku bisa berada di jurusan PPLG.</strong>
            </p>
        </div>

        <!-- Gaming Persona Card -->
        <div class="story-card">
            <div class="card-icon"><i class="fas fa-gamepad"></i></div>
            <h2>Gaming Persona</h2>
            <p>
                Orang-orang yang mengenal ku dalam game menyebut diri ku sebagai 
                <strong class="highlight">"Try Harder"</strong> dikarenakan cara ku bermain yang begitu ekstrem 
                dalam grinding untuk mencapai puncak. Padahal, aku mainnya santai banget dan mudah beradaptasi 
                dengan apapun yang muncul untuk melanjutkan progress dan menjadi puncak.
            </p>
        </div>

        <!-- Skills & Adaptability Card -->
        <div class="story-card">
            <div class="card-icon"><i class="fas fa-brain"></i></div>
            <h2>Skill & Adaptabilitas</h2>
            <p>
                Aku memiliki sesuatu yang unik dari diri ku, walaupun adaptasi itu adalah sebuah kemampuan yang hampir semua orang bisa punya, tetapi
                aku adalah tipe orang yang dapat <strong>beradaptasi dengan cepat</strong> terhadap sesuatu yang 
                harus aku hadapi di depan. <br> Aku memiliki skill yang cukup mahir dalam pengembangan backend sebuah website, memiliki logika yang lancar dan terus aktif bergerak menyelesaikan masalah
            </p>
            <div class="skill-tags">
                <span>Fast Learner</span>
                <span>Adaptable</span>
                <span>Problem Solver</span>
                <span>Grinder Mentality</span>
            </div>
        </div>
    </div>

    <!-- ========== NEW SKILLS SECTION ========== -->
    @if(isset($skill) && count($skill) > 0)
    <div class="skills-section">
        <div class="section-icon"><i class="fas fa-code"></i></div>
        <h2 class="skills-title">⚡ Technical Skills</h2>
        <div class="skills-grid">
            @foreach ($skill as $skilli)
                <div class="skill-card-item">
                    <div class="skill-icon-bullet"><i class="fas fa-caret-right"></i></div>
                    <span class="skill-name">{{ $skilli['title'] }}</span>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Quote Section (kuning) -->
    <div class="quote-section">
        <div class="quote-content">
            <i class="fas fa-quote-left"></i>
            <p class="quote-text">And... That's all about me.</p>
            <p class="quote-author" style="color: #ffd966;">ReyvanF left the game</p>
        </div>
    </div>
</div>

<style>
    /* Previous styles remain the same... */
    .about-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 1rem 0;
    }

    .about-header {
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

    .about-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        margin-bottom: 3rem;
    }

    .story-card {
        background: rgba(30, 15, 45, 0.5);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(156, 39, 176, 0.2);
        border-radius: 28px;
        padding: 2rem;
        transition: all 0.3s ease;
    }

    .story-card:hover {
        transform: translateY(-5px);
        border-color: rgba(156, 39, 176, 0.5);
        box-shadow: 0 20px 30px rgba(106, 27, 154, 0.2);
        background: rgba(30, 15, 45, 0.7);
    }

    .card-icon {
        font-size: 2.5rem;
        color: #ba68c8;
        margin-bottom: 1rem;
    }

    .story-card h2 {
        font-size: 1.8rem;
        margin-bottom: 1rem;
        color: white;
    }

    .story-card p {
        color: #d1c4e9;
        line-height: 1.7;
        margin-bottom: 1rem;
    }

    .highlight {
        color: #e1bee7;
        font-weight: 600;
    }

    .skill-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 0.7rem;
        margin-top: 1.2rem;
    }

    .skill-tags span {
        padding: 0.4rem 1rem;
        background: rgba(156, 39, 176, 0.2);
        border-radius: 50px;
        font-size: 0.8rem;
        color: #ce93d8;
        border: 1px solid rgba(156, 39, 176, 0.3);
    }

    /* NEW SKILLS SECTION STYLES */
    .skills-section {
        background: rgba(30, 15, 45, 0.4);
        backdrop-filter: blur(8px);
        border-radius: 40px;
        padding: 2rem;
        margin: 3rem 0;
        border: 1px solid rgba(156, 39, 176, 0.3);
        text-align: center;
    }

    .section-icon {
        font-size: 2.5rem;
        color: #ba68c8;
        margin-bottom: 0.5rem;
    }

    .skills-title {
        font-size: 2rem;
        margin-bottom: 2rem;
        background: linear-gradient(135deg, #e1bee7, #ce93d8);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        display: inline-block;
    }

    .skills-grid {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 1rem;
    }

    .skill-card-item {
        background: rgba(20, 10, 35, 0.7);
        border: 1px solid rgba(156, 39, 176, 0.4);
        border-radius: 60px;
        padding: 0.6rem 1.5rem;
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        transition: all 0.3s ease;
    }

    .skill-card-item:hover {
        transform: translateY(-3px);
        border-color: #9c27b0;
        background: rgba(156, 39, 176, 0.2);
        box-shadow: 0 8px 20px rgba(156, 39, 176, 0.2);
    }

    .skill-icon-bullet {
        color: #ba68c8;
        font-size: 0.9rem;
    }

    .skill-name {
        color: #e4d8f5;
        font-weight: 500;
        font-size: 1rem;
    }

    .quote-section {
        background: rgba(30, 15, 45, 0.6);
        border-radius: 40px;
        padding: 2rem;
        text-align: center;
        margin: 3rem 0;
        border: 1px solid rgba(156, 39, 176, 0.3);
        backdrop-filter: blur(10px);
    }

    .quote-content i {
        font-size: 2rem;
        color: #ffd966;
        opacity: 0.6;
        margin-bottom: 1rem;
    }

    .quote-text {
        font-size: 1.5rem;
        font-weight: 500;
        color: #f0e6ff;
        margin-bottom: 0.5rem;
    }

    .quote-author {
        font-size: 1.1rem;
        font-style: italic;
        letter-spacing: 1px;
    }

    .inspire-card {
        background: linear-gradient(135deg, rgba(156, 39, 176, 0.1), rgba(106, 27, 154, 0.1));
        border-radius: 30px;
        padding: 1.8rem;
        text-align: center;
        border-left: 4px solid #9c27b0;
    }

    .inspire-content i {
        font-size: 2rem;
        color: #ffd966;
        margin-bottom: 0.5rem;
        display: block;
    }

    .inspire-content p {
        font-size: 1rem;
        color: #c9b6e4;
        font-style: italic;
    }

    @media (max-width: 768px) {
        .page-title {
            font-size: 2rem;
        }
        .about-grid {
            grid-template-columns: 1fr;
        }
        .quote-text {
            font-size: 1.2rem;
        }
        .skills-title {
            font-size: 1.5rem;
        }
        .skill-card-item {
            padding: 0.5rem 1.2rem;
        }
    }
</style>
@endsection
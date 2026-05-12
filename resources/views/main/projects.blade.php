@extends('layouts.main')

@section('content')
<div class="projects-container">
    <div class="projects-header">
        <div class="badge">🚀 Portofolio</div>
        <h1 class="page-title">Projek <span>Saya</span></h1>
        <p class="page-subtitle">Beberapa karya yang telah saya buat</p>
    </div>

    @if(isset($projek) && count($projek) > 0)
        <div class="projects-grid">
            @foreach($projek as $project)
                <div class="project-card">
                    <div class="project-content">
                        <h3 class="project-title">{{ $project->title }}</h3>
                        <p class="project-description">{{ Str::limit($project->description, 255) }}</p>
                        @if($project->tech_stack)
                            <div class="project-tech">
                                @php
                                    $techs = is_array($project->tech_stack) ? $project->tech_stack : json_decode($project->tech_stack, true);
                                @endphp
                                @if($techs)
                                    @foreach($techs as $tech)
                                        <span class="tech-tag">{{ $tech }}</span>
                                    @endforeach
                                @endif
                            </div>
                        @endif
                        @if($project->link)
                            <a href="{{ $project->link }}" target="_blank" rel="noopener noreferrer" class="project-link-btn">
                                <i class="fas fa-external-link-alt"></i> Lihat Projek
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-folder-open"></i>
            </div>
            <h2>Belum Ada Projek</h2>
            <p>Saat ini belum ada proyek yang ditampilkan. Silakan cek kembali nanti.</p>
        </div>
    @endif
</div>

<style>
    /* Additional styles for Projects page */
    .projects-container {
        max-width: 1280px;
        margin: 0 auto;
        padding: 1rem 0;
    }

    .projects-header {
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

    .projects-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 2rem;
    }

    .project-card {
        background: rgba(30, 15, 45, 0.5);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(156, 39, 176, 0.2);
        border-radius: 24px;
        overflow: hidden;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
    }

    .project-card:hover {
        transform: translateY(-8px);
        border-color: rgba(156, 39, 176, 0.5);
        box-shadow: 0 20px 30px rgba(106, 27, 154, 0.3);
        background: rgba(30, 15, 45, 0.7);
    }

    .project-content {
        padding: 1.5rem;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .project-title {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 0.75rem;
        color: white;
    }

    .project-description {
        color: #b39ddb;
        font-size: 0.9rem;
        line-height: 1.6;
        margin-bottom: 1rem;
    }

    .project-tech {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-top: auto;
    }

    .tech-tag {
        padding: 0.25rem 0.8rem;
        background: rgba(156, 39, 176, 0.2);
        border-radius: 50px;
        font-size: 0.7rem;
        color: #ce93d8;
        border: 1px solid rgba(156, 39, 176, 0.3);
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: rgba(30, 15, 45, 0.4);
        backdrop-filter: blur(8px);
        border-radius: 48px;
        border: 1px solid rgba(156, 39, 176, 0.2);
    }

    .empty-icon {
        font-size: 5rem;
        color: #ba68c8;
        margin-bottom: 1rem;
    }

    .empty-state h2 {
        font-size: 1.8rem;
        margin-bottom: 0.5rem;
        color: white;
    }

    .empty-state p {
        color: #b39ddb;
    }

    @media (max-width: 768px) {
        .page-title {
            font-size: 2rem;
        }
        .projects-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection
@extends('layouts.app')

@section('title', $project->title)

@section('content')
<section class="project-detail">
    <div class="detail-wrapper">

        <a href="{{ url('/home#projects') }}" class="detail-back">← Kembali ke Projects</a>

        <img class="detail-cover" src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}">

        <h1>{{ $project->title }}</h1>
        <p class="detail-summary">{{ $project->description }}</p>

        @if ($project->link)
            <a href="{{ $project->link }}" target="_blank" class="btn-primary detail-visit">Kunjungi Website ↗</a>
        @endif

                @if (session('success'))
            <p style="color:#9BB882;margin-top:16px;">{{ session('success') }}</p>
        @endif

                @auth
            <div class="detail-actions">
                <a href="{{ route('projects.edit', $project) }}" class="btn-edit">✎ Edit</a>

                <form action="{{ route('projects.destroy', $project) }}" method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus project ini? Tindakan ini tidak bisa dibatalkan.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-delete">🗑 Hapus</button>
                </form>
            </div>
        @endauth

        <div class="detail-sections">

            @if ($project->home_detail)
                <article class="detail-card">
                    <span class="detail-num">01</span>
                    <div>
                        <h3>Halaman Home</h3>
                        <p>{!! nl2br(e($project->home_detail)) !!}</p>
                    </div>
                </article>
            @endif

            @if ($project->about_detail)
                <article class="detail-card">
                    <span class="detail-num">02</span>
                    <div>
                        <h3>Halaman About</h3>
                        <p>{!! nl2br(e($project->about_detail)) !!}</p>
                    </div>
                </article>
            @endif

            @if ($project->projects_detail)
                <article class="detail-card">
                    <span class="detail-num">03</span>
                    <div>
                        <h3>Halaman Projects</h3>
                        <p>{!! nl2br(e($project->projects_detail)) !!}</p>
                    </div>
                </article>
            @endif

            @if ($project->contact_detail)
                <article class="detail-card">
                    <span class="detail-num">04</span>
                    <div>
                        <h3>Halaman Kontak</h3>
                        <p>{!! nl2br(e($project->contact_detail)) !!}</p>
                    </div>
                </article>
            @endif

        </div>
    </div>
</section>
@endsection
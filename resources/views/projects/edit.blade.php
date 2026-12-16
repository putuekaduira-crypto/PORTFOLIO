@extends('layouts.app')

@section('title', 'Edit Project')

@section('content')
<section class="project-form-section">
    <div class="form-wrapper">

        <div class="form-header">
            <span class="form-badge">PORTFOLIO STUDIO</span>
            <h2>Edit <span>Project</span></h2>
            <p>Perbarui informasi project kamu.</p>
        </div>

        @if ($errors->any())
            <div class="form-errors" role="alert">
                <div class="error-title">
                    <span>⚠️</span>
                    <strong>Periksa kembali input berikut:</strong>
                </div>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('projects.update', $project) }}" method="POST" enctype="multipart/form-data" class="project-card-form" id="projectForm">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="title">Judul Project <span class="req">*</span></label>
                <div class="input-box">
                    <input type="text" id="title" name="title"
                        value="{{ old('title', $project->title) }}" required>
                </div>
            </div>

            <div class="form-group">
                <label for="description">Deskripsi Singkat <span class="req">*</span></label>
                <div class="input-box">
                    <textarea id="description" name="description" rows="4" required>{{ old('description', $project->description) }}</textarea>
                </div>
            </div>

            <div class="form-group">
                <label for="link">Link Project <span class="opt">(opsional)</span></label>
                <div class="input-box input-with-icon">
                    <span class="input-prefix">🔗</span>
                    <input type="url" id="link" name="link"
                        value="{{ old('link', $project->link) }}" placeholder="https://nama-project.com">
                </div>
            </div>

            <div class="form-group">
                <label for="home_detail">Penjelasan Halaman Home <span class="opt">(opsional)</span></label>
                <div class="input-box">
                    <textarea id="home_detail" name="home_detail" rows="3">{{ old('home_detail', $project->home_detail) }}</textarea>
                </div>
            </div>

            <div class="form-group">
                <label for="about_detail">Penjelasan Halaman About <span class="opt">(opsional)</span></label>
                <div class="input-box">
                    <textarea id="about_detail" name="about_detail" rows="3">{{ old('about_detail', $project->about_detail) }}</textarea>
                </div>
            </div>

            <div class="form-group">
                <label for="projects_detail">Penjelasan Halaman Projects <span class="opt">(opsional)</span></label>
                <div class="input-box">
                    <textarea id="projects_detail" name="projects_detail" rows="3">{{ old('projects_detail', $project->projects_detail) }}</textarea>
                </div>
            </div>

            <div class="form-group">
                <label for="contact_detail">Penjelasan Halaman Kontak <span class="opt">(opsional)</span></label>
                <div class="input-box">
                    <textarea id="contact_detail" name="contact_detail" rows="3">{{ old('contact_detail', $project->contact_detail) }}</textarea>
                </div>
            </div>

            <div class="form-group">
                <label for="image">Thumbnail Project <span class="opt">(kosongkan jika tidak diganti)</span></label>
                <div class="dropzone has-file" id="dropzone">
                    <input type="file" id="image" name="image" accept="image/*">

                    <div class="dropzone-placeholder" id="dropzonePlaceholder" hidden>
                        <div class="upload-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="17 8 12 3 7 8"/>
                                <line x1="12" y1="3" x2="12" y2="15"/>
                            </svg>
                        </div>
                        <p class="drop-title">Klik untuk pilih gambar <span>atau seret ke sini</span></p>
                        <small>PNG, JPG, WEBP — Maksimal 2MB</small>
                    </div>

                    <div class="image-preview" id="imagePreview" style="pointer-events:none;">
                         <img src="{{ asset('storage/' . $project->image) }}" alt="Thumbnail saat ini" id="previewImg">
                            <div class="preview-info">
                                 <span id="fileName">Gambar saat ini. Klik area ini untuk mengganti.</span>
                                <span class="btn-change-img">Ganti Gambar</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('projects.show', $project) }}" class="btn-cancel">Batal</a>
                <button type="submit" class="btn-submit" id="submitBtn">
                    <span class="btn-text">Simpan Perubahan</span>
                    <span class="btn-arrow">→</span>
                </button>
            </div>
        </form>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const fileInput = document.getElementById('image');
        const previewImg = document.getElementById('previewImg');
        const fileName = document.getElementById('fileName');
        const form = document.getElementById('projectForm');
        const submitBtn = document.getElementById('submitBtn');

        fileInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (!file || !file.type.startsWith('image/')) return;
            const reader = new FileReader();
            reader.onload = (ev) => {
                previewImg.src = ev.target.result;
                fileName.textContent = `${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)`;
            };
            reader.readAsDataURL(file);
        });

        form.addEventListener('submit', () => {
            submitBtn.classList.add('is-loading');
            submitBtn.querySelector('.btn-text').textContent = 'Menyimpan...';
        });
    });
</script>
@endsection
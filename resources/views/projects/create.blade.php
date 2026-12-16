@extends('layouts.app')

@section('title', 'Tambah Project')

@section('content')
<section class="project-form-section">
    <div class="form-wrapper">
        <!-- Header Form -->
        <div class="form-header">
            <span class="form-badge">PORTFOLIO STUDIO</span>
            <h2>Tambah <span>Project</span> Baru</h2>
            <p>Unggah karya terbaikmu untuk ditampilkan di halaman portofolio.</p>
        </div>

        <!-- Alert Error Validasi -->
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

        <!-- Kartu Form -->
        <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data" class="project-card-form" id="projectForm">
            @csrf

            <!-- Judul -->
            <div class="form-group">
                <label for="title">Judul Project <span class="req">*</span></label>
                <div class="input-box">
                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title') }}"
                        placeholder="Contoh: Sistem Manajemen Inventaris Laravel"
                        required
                    >
                </div>
            </div>

            <!-- Deskripsi -->
            <div class="form-group">
                <label for="description">Deskripsi Singkat <span class="req">*</span></label>
                <div class="input-box">
                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        placeholder="Jelaskan fitur utama, peranmu, dan teknologi yang digunakan..."
                        required
                    >{{ old('description') }}</textarea>
                </div>
            </div>

            <!-- Link Project -->
            <div class="form-group">
                <label for="link">Link Project <span class="opt">(opsional)</span></label>
                <div class="input-box input-with-icon">
                    <span class="input-prefix">🔗</span>
                    <input
                        type="url"
                        id="link"
                        name="link"
                        value="{{ old('link') }}"
                        placeholder="https://nama-project.com"
                    >
                </div>
            </div>

                        <!-- Penjelasan Halaman Home -->
            <div class="form-group">
                <label for="home_detail">Penjelasan Halaman Home <span class="opt">(opsional)</span></label>
                <div class="input-box">
                    <textarea
                        id="home_detail"
                        name="home_detail"
                        rows="3"
                        placeholder="Jelaskan isi dan fungsi halaman Home..."
                    >{{ old('home_detail') }}</textarea>
                </div>
            </div>

            <!-- Penjelasan Halaman About -->
            <div class="form-group">
                <label for="about_detail">Penjelasan Halaman About <span class="opt">(opsional)</span></label>
                <div class="input-box">
                    <textarea
                        id="about_detail"
                        name="about_detail"
                        rows="3"
                        placeholder="Jelaskan isi dan fungsi halaman About..."
                    >{{ old('about_detail') }}</textarea>
                </div>
            </div>

            <!-- Penjelasan Halaman Projects -->
            <div class="form-group">
                <label for="projects_detail">Penjelasan Halaman Projects <span class="opt">(opsional)</span></label>
                <div class="input-box">
                    <textarea
                        id="projects_detail"
                        name="projects_detail"
                        rows="3"
                        placeholder="Jelaskan isi dan fungsi halaman Projects..."
                    >{{ old('projects_detail') }}</textarea>
                </div>
            </div>

            <!-- Penjelasan Halaman Kontak -->
            <div class="form-group">
                <label for="contact_detail">Penjelasan Halaman Kontak <span class="opt">(opsional)</span></label>
                <div class="input-box">
                    <textarea
                        id="contact_detail"
                        name="contact_detail"
                        rows="3"
                        placeholder="Jelaskan isi dan fungsi halaman Kontak..."
                    >{{ old('contact_detail') }}</textarea>
                </div>
            </div>

            <!-- Upload Gambar Interaktif -->
            <div class="form-group">
                <label for="image">Thumbnail Project <span class="req">*</span></label>
                <div class="dropzone" id="dropzone">
                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept="image/*"
                        required
                    >
                    <div class="dropzone-placeholder" id="dropzonePlaceholder">
                        <div class="upload-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="17 8 12 3 7 8"/>
                                <line x1="12" y1="3" x2="12" y2="15"/>
                            </svg>
                        </div>
                        <p class="drop-title">Klik untuk pilih gambar <span>atau seret ke sini</span></p>
                        <small>PNG, JPG, WEBP — Maksimal 2MB (Rasio 16:9 disarankan)</small>
                    </div>

                    <!-- Preview Gambar Otomatis -->
                    <div class="image-preview" id="imagePreview" hidden>
                        <img src="" alt="Preview Thumbnail" id="previewImg">
                        <div class="preview-info">
                            <span id="fileName">gambar.png</span>
                            <button type="button" class="btn-change-img" id="removeImgBtn">Ganti Gambar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="form-actions">
                <a href="{{ url()->previous() }}" class="btn-cancel">Batal</a>
                <button type="submit" class="btn-submit" id="submitBtn">
                    <span class="btn-text">Simpan Project</span>
                    <span class="btn-arrow">→</span>
                </button>
            </div>
        </form>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const dropzone = document.getElementById('dropzone');
        const fileInput = document.getElementById('image');
        const placeholder = document.getElementById('dropzonePlaceholder');
        const preview = document.getElementById('imagePreview');
        const previewImg = document.getElementById('previewImg');
        const fileName = document.getElementById('fileName');
        const removeBtn = document.getElementById('removeImgBtn');
        const form = document.getElementById('projectForm');
        const submitBtn = document.getElementById('submitBtn');

        function handleFile(file) {
            if (!file || !file.type.startsWith('image/')) return;
            const reader = new FileReader();
            reader.onload = (e) => {
                previewImg.src = e.target.result;
                fileName.textContent = `${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)`;
                placeholder.hidden = true;
                preview.hidden = false;
                dropzone.classList.add('has-file');
            };
            reader.readAsDataURL(file);
        }

        fileInput.addEventListener('change', (e) => {
            if (e.target.files.length) handleFile(e.target.files[0]);
        });

        // Efek Drag & Drop
        ['dragenter', 'dragover'].forEach(evt => {
            dropzone.addEventListener(evt, (e) => {
                e.preventDefault();
                dropzone.classList.add('is-dragover');
            });
        });

        ['dragleave', 'drop'].forEach(evt => {
            dropzone.addEventListener(evt, (e) => {
                e.preventDefault();
                dropzone.classList.remove('is-dragover');
            });
        });

        dropzone.addEventListener('drop', (e) => {
            const files = e.dataTransfer.files;
            if (files.length) {
                fileInput.files = files;
                handleFile(files[0]);
            }
        });

        // Reset gambar
        removeBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            fileInput.value = '';
            preview.hidden = true;
            placeholder.hidden = false;
            dropzone.classList.remove('has-file');
        });

        // Animasi loading saat submit
        form.addEventListener('submit', () => {
            submitBtn.classList.add('is-loading');
            submitBtn.querySelector('.btn-text').textContent = 'Menyimpan...';
        });
    });
</script>
@endsection
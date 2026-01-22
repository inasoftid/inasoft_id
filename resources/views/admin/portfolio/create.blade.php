@extends('admin.layout')

@section('title', 'Tambah Portfolio')
@section('header', 'Tambah Portfolio Baru')
@section('header-subtitle', 'Tambahkan project portfolio baru ke dalam sistem')

@section('content')
<div class="content-section">
    <div class="content-card">
        <form action="{{ route('admin.portfolio.store') }}" method="POST" enctype="multipart/form-data" class="form-full">
            @csrf

            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-info-circle"></i> Informasi Dasar
                </h3>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="title" class="form-label required">Judul Portfolio</label>
                        <input type="text" id="title" name="title" class="form-control" placeholder="Nama project atau portfolio" value="{{ old('title') }}" required>
                        @error('title')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="category" class="form-label required">Kategori</label>
                        <input type="text" id="category" name="category" class="form-control" placeholder="Web Design, Mobile App, etc." value="{{ old('category') }}" required>
                        @error('category')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="description" class="form-label required">Deskripsi Project</label>
                    <textarea id="description" name="description" class="form-control" rows="4" placeholder="Jelaskan detail tentang project ini..." required>{{ old('description') }}</textarea>
                    @error('description')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-image"></i> Media & Visual
                </h3>

                <div class="form-group">
                    <label for="image" class="form-label required">Gambar Portfolio</label>
                    <div class="upload-area" id="uploadArea">
                        <input type="file" id="image" name="image" class="upload-input" accept="image/*" required>
                        <div class="upload-placeholder">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p class="upload-text">Klik atau drag & drop gambar di sini</p>
                            <span class="upload-hint">JPG, PNG, GIF - Maksimal 2MB</span>
                        </div>
                        <div class="upload-preview" style="display: none;">
                            <img id="imagePreview" src="" alt="Preview">
                            <button type="button" class="remove-preview" onclick="removeImage()">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    @error('image')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-cog"></i> Detail Project
                </h3>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="client" class="form-label required">Klien</label>
                        <input type="text" id="client" name="client" class="form-control" placeholder="Nama klien atau perusahaan" value="{{ old('client') }}" required>
                        @error('client')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="year" class="form-label required">Tahun</label>
                        <input type="number" id="year" name="year" class="form-control" min="2000" max="2100" placeholder="2024" value="{{ old('year', date('Y')) }}" required>
                        @error('year')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="technologies" class="form-label">Teknologi yang Digunakan</label>
                    <textarea id="technologies" name="technologies" class="form-control" rows="3" placeholder="React, Tailwind CSS, Node.js, MongoDB (pisahkan dengan koma)">{{ old('technologies') }}</textarea>
                    <small class="form-hint">Pisahkan setiap teknologi dengan koma</small>
                    @error('technologies')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="link" class="form-label">Link Project</label>
                    <input type="text" id="link" name="link" class="form-control" placeholder="https://example.com" value="{{ old('link') }}">
                    @error('link')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-actions-sticky">
                <div class="form-actions-content">
                    <a href="{{ route('admin.portfolio.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Portfolio
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
// Image preview
document.getElementById('image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('imagePreview').src = e.target.result;
            document.querySelector('.upload-placeholder').style.display = 'none';
            document.querySelector('.upload-preview').style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
});

function removeImage() {
    document.getElementById('image').value = '';
    document.querySelector('.upload-placeholder').style.display = 'flex';
    document.querySelector('.upload-preview').style.display = 'none';
}

// Drag and drop
const uploadArea = document.getElementById('uploadArea');
const uploadInput = document.getElementById('image');

['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
    uploadArea.addEventListener(eventName, preventDefaults, false);
});

function preventDefaults(e) {
    e.preventDefault();
    e.stopPropagation();
}

['dragenter', 'dragover'].forEach(eventName => {
    uploadArea.addEventListener(eventName, () => uploadArea.classList.add('drag-over'), false);
});

['dragleave', 'drop'].forEach(eventName => {
    uploadArea.addEventListener(eventName, () => uploadArea.classList.remove('drag-over'), false);
});

uploadArea.addEventListener('drop', function(e) {
    const dt = e.dataTransfer;
    const files = dt.files;
    uploadInput.files = files;
    uploadInput.dispatchEvent(new Event('change'));
});
</script>
@endsection

@extends('admin.layout')

@section('title', 'Edit Blog')
@section('header', 'Edit Blog')
@section('header-subtitle', 'Perbarui konten dan informasi artikel blog')

@section('content')
<div class="content-section">
    <div class="content-card">
        <form action="{{ route('admin.blog.update', $blog['id']) }}" method="POST" enctype="multipart/form-data" class="form-full">
            @csrf
            @method('PUT')

            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-heading"></i> Informasi Artikel
                </h3>

                <div class="form-group">
                    <label for="title" class="form-label required">Judul Blog</label>
                    <input type="text" id="title" name="title" class="form-control" placeholder="Masukkan judul artikel yang menarik" value="{{ old('title', $blog->title) }}" required>
                    @error('title')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="category" class="form-label required">Kategori</label>
                        <input type="text" id="category" name="category" class="form-control" placeholder="Web Development, Tips & Trik, etc." value="{{ old('category', $blog->category) }}" required>
                        @error('category')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="read_time" class="form-label">Waktu Baca (menit)</label>
                        <input type="number" id="read_time" name="read_time" class="form-control" min="1" placeholder="5" value="{{ old('read_time', $blog->read_time) }}">
                        @error('read_time')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="excerpt" class="form-label required">Ringkasan (Excerpt)</label>
                    <textarea id="excerpt" name="excerpt" class="form-control" rows="3" placeholder="Tulis ringkasan singkat dari artikel (max 500 karakter)" required>{{ old('excerpt', $blog->excerpt) }}</textarea>
                    <small class="form-hint">Maksimal 500 karakter</small>
                    @error('excerpt')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-image"></i> Gambar Featured
                </h3>

                <div class="form-group">
                    <label for="featured_image" class="form-label">Upload Gambar</label>
                    <div class="upload-area" id="uploadArea">
                        <input type="file" id="featured_image" name="featured_image" class="upload-input" accept="image/*">
                        <div class="upload-placeholder" style="{{ $blog->featured_image ? 'display: none;' : '' }}">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p class="upload-text">Klik atau drag & drop gambar di sini</p>
                            <span class="upload-hint">JPG, PNG, GIF - Maksimal 2MB</span>
                        </div>
                        <div class="upload-preview" style="{{ $blog->featured_image ? 'display: block;' : 'display: none;' }}">
                            <img id="imagePreview" src="{{ $blog->featured_image ? asset('storage/' . $blog->featured_image) : '' }}" alt="Preview">
                            <button type="button" class="remove-preview" onclick="removeImage()">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <small class="form-hint">Biarkan kosong jika tidak ingin mengubah gambar</small>
                    @error('featured_image')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-file-alt"></i> Konten Artikel
                </h3>

                <div class="form-group">
                    <label for="content" class="form-label required">Konten Blog</label>
                    <textarea id="content" name="content" class="form-control" rows="15" placeholder="Tulis konten lengkap artikel di sini..." required>{{ old('content', $blog->content) }}</textarea>
                    @error('content')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="tags" class="form-label">Tags</label>
                    <input type="text" id="tags" name="tags" class="form-control" placeholder="laravel, php, web development" value="{{ old('tags', $blog->tags) }}">
                    <small class="form-hint">Pisahkan setiap tag dengan koma</small>
                    @error('tags')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-user-edit"></i> Informasi Penulis
                </h3>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="author" class="form-label required">Nama Penulis</label>
                        <input type="text" id="author" name="author" class="form-control" placeholder="Nama penulis" value="{{ old('author', $blog->author) }}" required>
                        @error('author')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="author_bio" class="form-label">Bio Penulis</label>
                        <input type="text" id="author_bio" name="author_bio" class="form-control" placeholder="Informasi singkat tentang penulis" value="{{ old('author_bio', $blog->author_bio) }}">
                        @error('author_bio')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-actions-sticky">
                <div class="form-actions-content">
                    <a href="{{ route('admin.blog.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Blog
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
// Image preview
document.getElementById('featured_image').addEventListener('change', function(e) {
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
    document.getElementById('featured_image').value = '';
    document.querySelector('.upload-placeholder').style.display = 'flex';
    document.querySelector('.upload-preview').style.display = 'none';
}

// Drag and drop
const uploadArea = document.getElementById('uploadArea');
const uploadInput = document.getElementById('featured_image');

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

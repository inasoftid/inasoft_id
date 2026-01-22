@extends('admin.layout')

@section('title', 'Edit Service')
@section('header', 'Edit Service')
@section('header-subtitle', 'Perbarui informasi dan detail layanan')

@section('content')
<div class="content-section">
    <div class="content-card">
        <form action="{{ route('admin.service.update', $service->id) }}" method="POST" enctype="multipart/form-data" class="form-full">
            @csrf
            @method('PUT')

            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-info-circle"></i> Informasi Layanan
                </h3>

                <div class="form-group">
                    <label for="title" class="form-label required">Nama Service</label>
                    <input type="text" id="title" name="title" class="form-control" placeholder="Misal: Web Development, Mobile App, UI/UX Design" value="{{ old('title', $service->title) }}" required>
                    @error('title')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description" class="form-label required">Deskripsi Service</label>
                    <textarea id="description" name="description" class="form-control" rows="4" placeholder="Jelaskan detail layanan ini..." required>{{ old('description', $service->description) }}</textarea>
                    @error('description')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="price" class="form-label">Harga (Rp)</label>
                    <input type="number" id="price" name="price" class="form-control" step="0.01" min="0" placeholder="0" value="{{ old('price', $service->price) }}">
                    <small class="form-hint">Opsional. Kosongkan jika harga akan ditentukan kemudian</small>
                    @error('price')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-image"></i> Visual & Icon
                </h3>

                <div class="form-group">
                    <label for="image" class="form-label">Gambar Service</label>
                    <div class="upload-area" id="uploadArea">
                        <input type="file" id="image" name="image" class="upload-input" accept="image/*">
                        <div class="upload-placeholder" style="{{ $service->image ? 'display: none;' : '' }}">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p class="upload-text">Klik atau drag & drop gambar di sini</p>
                            <span class="upload-hint">JPG, PNG, GIF - Maksimal 2MB</span>
                        </div>
                        <div class="upload-preview" style="{{ $service->image ? 'display: block;' : 'display: none;' }}">
                            <img id="imagePreview" src="{{ $service->image ? asset('storage/' . $service->image) : '' }}" alt="Preview">
                            <button type="button" class="remove-preview" onclick="removeImage()">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <small class="form-hint">Biarkan kosong jika tidak ingin mengubah gambar</small>
                    @error('image')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="icon" class="form-label">Icon (Font Awesome)</label>
                    <input type="text" id="icon" name="icon" class="form-control" placeholder="Misal: fas fa-code, fas fa-mobile-alt" value="{{ old('icon', $service->icon) }}">
                    <small class="form-hint">
                        Lihat <a href="https://fontawesome.com/search" target="_blank" class="text-primary">Font Awesome Icons</a> untuk mencari icon
                    </small>
                    @error('icon')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-list-check"></i> Fitur & Keunggulan
                </h3>

                <div class="form-group">
                    <label for="features" class="form-label">Fitur Layanan</label>
                    <textarea id="features" name="features" class="form-control" rows="6" placeholder="Fitur-fitur yang ditawarkan (pisahkan dengan baris baru)">{{ old('features', $service->features) }}</textarea>
                    <small class="form-hint">Tulis setiap fitur dalam baris terpisah</small>
                    @error('features')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-actions-sticky">
                <div class="form-actions-content">
                    <a href="{{ route('admin.service.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Service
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

@extends('admin.layout')

@section('title', 'Blog Management')
@section('header', 'Blog Management')
@section('header-subtitle', 'Create, edit and manage your blog posts')

@section('content')
<div class="table-container">
    <div class="table-header">
        <h2><i class="fas fa-newspaper"></i> Daftar Blog</h2>
        <a href="{{ route('admin.blog.create') }}" class="btn-primary">
            <i class="fas fa-plus-circle"></i> Tambah Blog
        </a>
    </div>

    @if(count($blogs) > 0)
    <table>
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th style="width: 35%;">Judul</th>
                <th style="width: 20%;">Kategori</th>
                <th style="width: 20%;">Penulis</th>
                <th style="width: 15%;">Tanggal</th>
                <th style="width: 15%;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($blogs as $index => $blog)
            <tr style="animation: slideIn {{ 0.3 + $index * 0.1 }}s ease;">
                <td style="font-weight: 600; color: var(--primary);">{{ $index + 1 }}</td>
                <td>
                    <strong style="display: block; margin-bottom: 2px;">{{ $blog['title'] }}</strong>
                    <span style="font-size: 12px; color: var(--gray);">{{ Str::limit($blog['excerpt'], 40) }}</span>
                </td>
                <td>
                    <span class="badge badge-secondary">{{ $blog['category'] }}</span>
                </td>
                <td>{{ $blog['author'] }}</td>
                <td>
                    <span style="font-size: 12px;">{{ \Carbon\Carbon::parse($blog['date'])->format('d M Y') }}</span>
                </td>
                <td>
                    <div class="action-buttons">
                        <a href="{{ route('admin.blog.edit', $blog['id']) }}" class="btn-edit" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.blog.destroy', $blog['id']) }}" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin akan menghapus data ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete" title="Hapus">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div class="empty-state">
        <i class="fas fa-newspaper"></i>
        <h3>Belum Ada Blog</h3>
        <p>Mulai dengan membuat artikel blog pertama Anda untuk berbagi insights dan tips</p>
        <a href="{{ route('admin.blog.create') }}" class="btn-primary" style="margin-top: 20px;">
            <i class="fas fa-plus-circle"></i> Buat Blog Pertama
        </a>
    </div>
    @endif
</div>

<style>
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@endsection

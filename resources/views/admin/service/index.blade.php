@extends('admin.layout')

@section('title', 'Service Management')
@section('header', 'Service Management')
@section('header-subtitle', 'Manage and showcase your services')

@section('content')
<div class="table-container">
    <div class="table-header">
        <h2><i class="fas fa-cogs"></i> Daftar Service</h2>
        <a href="{{ route('admin.service.create') }}" class="btn-primary">
            <i class="fas fa-plus-circle"></i> Tambah Service
        </a>
    </div>

    @if(count($services) > 0)
    <table>
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th style="width: 40%;">Judul Service</th>
                <th style="width: 30%;">Deskripsi</th>
                <th style="width: 15%;">Icon</th>
                <th style="width: 15%;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($services as $index => $service)
            <tr style="animation: slideIn {{ 0.3 + $index * 0.1 }}s ease;">
                <td style="font-weight: 600; color: var(--primary);">{{ $index + 1 }}</td>
                <td>
                    <strong style="display: block;">{{ $service['title'] }}</strong>
                </td>
                <td>
                    <span style="font-size: 12px; color: var(--gray);">{{ Str::limit($service['description'], 40) }}</span>
                </td>
                <td>
                    <div style="width: 40px; height: 40px; border-radius: 8px; background: linear-gradient(135deg, var(--primary), #0052A3); display: flex; align-items: center; justify-content: center; color: white; font-size: 18px;">
                        <i class="{{ $service['icon'] }}"></i>
                    </div>
                </td>
                <td>
                    <div class="action-buttons">
                        <a href="{{ route('admin.service.edit', $service['id']) }}" class="btn-edit" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.service.destroy', $service['id']) }}" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin akan menghapus data ini?');">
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
        <i class="fas fa-cogs"></i>
        <h3>Belum Ada Service</h3>
        <p>Mulai dengan membuat service pertama Anda untuk menampilkan layanan terbaik</p>
        <a href="{{ route('admin.service.create') }}" class="btn-primary" style="margin-top: 20px;">
            <i class="fas fa-plus-circle"></i> Buat Service Pertama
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

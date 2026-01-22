@extends('admin.layout')

@section('title', 'Portfolio Management')
@section('header', 'Portfolio Management')
@section('header-subtitle', 'Manage and organize your portfolio projects')

@section('content')
<div class="table-container">
    <div class="table-header">
        <h2><i class="fas fa-briefcase"></i> Daftar Portfolio</h2>
        <a href="{{ route('admin.portfolio.create') }}" class="btn-primary">
            <i class="fas fa-plus-circle"></i> Tambah Portfolio
        </a>
    </div>

    @if(count($portfolios) > 0)
    <table>
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th style="width: 35%;">Judul</th>
                <th style="width: 20%;">Kategori</th>
                <th style="width: 20%;">Klien</th>
                <th style="width: 10%;">Tahun</th>
                <th style="width: 15%;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($portfolios as $index => $portfolio)
            <tr style="animation: slideIn {{ 0.3 + $index * 0.1 }}s ease;">
                <td style="font-weight: 600; color: var(--primary);">{{ $index + 1 }}</td>
                <td>
                    <strong style="display: block; margin-bottom: 2px;">{{ $portfolio['title'] }}</strong>
                    <span style="font-size: 12px; color: var(--gray);">{{ Str::limit($portfolio['description'], 40) }}</span>
                </td>
                <td>
                    <span class="badge badge-primary">{{ $portfolio['category'] }}</span>
                </td>
                <td>{{ $portfolio['client'] }}</td>
                <td><strong>{{ $portfolio['year'] }}</strong></td>
                <td>
                    <div class="action-buttons">
                        <a href="{{ route('admin.portfolio.edit', $portfolio['id']) }}" class="btn-edit" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.portfolio.destroy', $portfolio['id']) }}" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin akan menghapus data ini?');">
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
        <i class="fas fa-briefcase"></i>
        <h3>Belum Ada Portfolio</h3>
        <p>Mulai dengan membuat portfolio pertama Anda untuk menampilkan karya terbaik</p>
        <a href="{{ route('admin.portfolio.create') }}" class="btn-primary" style="margin-top: 20px;">
            <i class="fas fa-plus-circle"></i> Buat Portfolio Pertama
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

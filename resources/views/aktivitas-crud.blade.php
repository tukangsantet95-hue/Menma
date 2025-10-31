@extends('layouts.app')

@section('title', 'Daftar Aktivitas - Portfolio Astronomi')

@push('styles')
<style>
    /* Activities Section */
    .activities-section {
        margin-bottom: 80px;
    }

    .activities-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        margin-top: 30px;
    }

    .activity-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        padding: 30px;
        transition: all 0.3s ease;
        border: 1px solid rgba(255, 255, 255, 0.2);
        cursor: pointer;
        text-align: center;
    }

    .activity-card:hover {
        transform: translateY(-10px);
        background: rgba(100, 181, 246, 0.2);
        box-shadow: 0 15px 35px rgba(100, 181, 246, 0.3);
    }

    .activity-icon {
        font-size: 3em;
        margin-bottom: 20px;
        display: block;
    }

    .activity-card h3 {
        color: #64b5f6;
        margin-bottom: 15px;
        font-size: 1.3em;
    }

    /* Contact Section */
    .contact-section {
        height: 440px;
        width: 95%;
        background-color: transparent;
        position: absolute;
        top: 80%;
        left: 30px;
    }

    /* Table Styling */
    .table-container {
        max-width: 1200px;
        margin: 40px auto;
        padding: 20px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 15px;
        backdrop-filter: blur(10px);
    }

    .page-title {
        color: #64b5f6;
        text-align: center;
        margin-bottom: 30px;
        font-size: 2.5em;
        text-shadow: 0 0 20px rgba(100, 181, 246, 0.5);
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: rgba(255, 255, 255, 0.7);
        font-size: 1.2em;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 10px;
        overflow: hidden;
    }

    thead {
        background: rgba(100, 181, 246, 0.2);
    }

    th {
        padding: 15px;
        text-align: left;
        color: #64b5f6;
        font-weight: bold;
        border-bottom: 2px solid rgba(100, 181, 246, 0.3);
    }

    td {
        padding: 15px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        color: rgba(255, 255, 255, 0.9);
    }

    tbody tr {
        transition: all 0.3s ease;
    }

    tbody tr:hover {
        background: rgba(100, 181, 246, 0.1);
    }

    .action-link {
        text-decoration: none;
        padding: 6px 12px;
        border-radius: 5px;
        margin-right: 5px;
        display: inline-block;
        transition: all 0.3s ease;
        font-weight: bold;
    }

    .action-link:hover {
        opacity: 0.8;
        transform: translateY(-2px);
    }

    .delete-btn {
        color: red;
        background: none;
        border: none;
        padding: 6px 12px;
        cursor: pointer;
        font-weight: bold;
        border-radius: 5px;
        transition: all 0.3s ease;
    }

    .delete-btn:hover {
        background: rgba(255, 0, 0, 0.2);
        transform: translateY(-2px);
    }

    .status-badge {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 0.9em;
        font-weight: bold;
    }

    .status-selesai {
        background: rgba(76, 175, 80, 0.3);
        color: #4caf50;
    }

    .status-pending {
        background: rgba(255, 152, 0, 0.3);
        color: #ff9800;
    }

    /* Responsive */
    @media (max-width: 768px) {
        table {
            font-size: 0.9em;
        }
        
        th, td {
            padding: 10px 5px;
        }
    }
</style>
@endpush

@section('content')
<div class="table-container">
    <h2 class="text-center text-2xl font-bold">Daftar tamu aktivitas</h2>
    
    @if(session('success'))
        <div class="alert alert-success" style="padding: 15px; background: rgba(76, 175, 80, 0.2); color: #4caf50; border-radius: 8px; margin-bottom: 20px; text-align: center;">
            {{ session('success') }}
        </div>
    @endif

    @if($aktivitas->isEmpty())
        <div class="empty-state">
            <p>📭 Belum ada aktivitas yang tersimpan.</p>
            <a href="{{ route('aktivitas.crud.list') }}" class="cta-button" style="margin-top: 20px; display: inline-block;">
                ➕ Tambah Aktivitas Baru
            </a>
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Aktivitas</th>
                    <th>Deskripsi</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($aktivitas as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td><strong>{{ $item->nama_aktivitas }}</strong></td>
                        <td>{{ Str::limit($item->deskripsi, 50) }}</td>
                        <td>{{ $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->format('d M Y H:i') : '-' }}</td>
                        <td>
                            <span class="status-badge {{ $item->status ? 'status-selesai' : 'status-pending' }}">
                                {{ $item->status ? '✓ Selesai' : '⏳ Pending' }}
                            </span>
                        </td>
                        <td>
                            {{-- Tombol Edit --}}
                            <a href="{{ route('aktivitas.edit', $item->id) }}" 
                               class="action-link" 
                               style="color: #4caf50;">
                                ✏️ Edit
                            </a>
                            
                            {{-- Form Hapus --}}
                            <form action="{{ route('aktivitas.destroy', $item->id) }}" 
                                  method="POST" 
                                  class="delete-form" 
                                  onsubmit="return confirm('⚠️ Yakin ingin menghapus aktivitas \"{{ $item->nama_aktivitas }}\"?');"
                                  style="display: inline;">
                                
                                @csrf
                                @method('DELETE')
                                
                                <button type="submit" class="delete-btn">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
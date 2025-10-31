@extends('layouts.app')

@section('title', 'Aktivitas & Kontak - Portfolio Astronomi')
<style>
    .contact-section {

        height: 440px;
        width: 95%;
        background-color: transparent;
        position: absolute;
        top: 20%;
        left: 30px;
    }

    .contact-form {
        max-width: 600px;
        margin: 0 auto 50px;
        text-align: left;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #64b5f6;
        font-weight: bold;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid rgba(100, 181, 246, 0.3);
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.1);
        color: white;
        font-size: 1em;
        transition: all 0.3s ease;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #64b5f6;
        box-shadow: 0 0 10px rgba(100, 181, 246, 0.3);
    }

    .form-group input::placeholder,
    .form-group textarea::placeholder {
        color: rgba(255, 255, 255, 0.6);
    }

    .contact-info {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
        margin-top: 50px;
    }

    .contact-item {
        background: rgba(255, 255, 255, 0.1);
        padding: 25px;
        border-radius: 15px;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .contact-item:hover {
        background: rgba(100, 181, 246, 0.2);
        transform: translateY(-5px);
    }

    .contact-item i {
        font-size: 2em;
        margin-bottom: 15px;
        display: block;
    }

    .contact-item h3 {
        color: #64b5f6;
        margin-bottom: 10px;
    }

    .contact-item p {
        opacity: 0.9;
    }


</style>

<<section class="contact-section">
    <h2 class="text-center text-2xl font-bold">Tambahkan Aktivitas</h2>

 
    <form class="contact-form" action="{{ route('aktivitas.store') }}" method="POST">
        @csrf
        
        <div class="form-group @error('nama_aktivitas') has-error @enderror">
            <label for="nama_aktivitas">Nama Aktivitas</label>
            <input type="text" 
                   id="nama_aktivitas" 
                   name="nama_aktivitas" 
                   placeholder="Masukkan nama aktivitas" 
                   value="{{ old('nama_aktivitas') }}" 
                   required>
            @error('nama_aktivitas')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="form-group @error('tanggal') has-error @enderror">
            <label for="tanggal">Tanggal & Waktu</label>
            <input type="datetime-local" 
                   id="tanggal" 
                   name="tanggal" 
                   value="{{ old('tanggal') }}" 
                   min="{{ now()->format('Y-m-d\TH:i') }}"
                   required>
            @error('tanggal')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="form-group @error('deskripsi') has-error @enderror">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" 
                      name="deskripsi" 
                      rows="5" 
                      placeholder="Tulis deskripsi aktivitas di sini..." 
                      required>{{ old('deskripsi') }}</textarea>
            @error('deskripsi')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        
        <div style="text-align: center;">
            <button type="submit" class="cta-button" id="submitBtn">Simpan Aktivitas Baru 💾</button>
        </div>
    </form>
</section>

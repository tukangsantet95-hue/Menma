@extends('layouts.app')

@section('title', 'Beranda & Profil - Portfolio Astronomi')

@push('styles')
<style>
    /* Home Section */
    .home-section {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        min-height: 60vh;
        position: relative;
        margin-bottom: 80px;
    }

    .hero-content p {
        font-size: 1.3em;
        margin-bottom: 30px;
        opacity: 0.9;
    }

    /* About Section */
    .about-section {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 50px;
        align-items: center;
        margin-top: 50px;
    }

    .profile-image {
        width: 250px;
        height: 250px;
        border-radius: 50%;
        background: linear-gradient(45deg, #64b5f6, #9c27b0);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        position: relative;
        overflow: hidden;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .profile-image:hover {
        transform: scale(1.1) rotate(5deg);
        box-shadow: 0 15px 35px rgba(100, 181, 246, 0.4);
    }

    .profile-image img {
        width: 90%;
        height: 90%;
        border-radius: 50%;
        object-fit: cover;
    }

    .profile-placeholder {
        font-size: 3em;
        color: white;
    }

    .about-content p {
        font-size: 1.1em;
        margin-bottom: 15px;
        opacity: 0.9;
    }

    .about-content .description {
        margin-top: 25px;
        font-style: italic;
        background: rgba(255, 255, 255, 0.05);
        padding: 20px;
        border-radius: 10px;
        border-left: 4px solid #64b5f6;
    }
</style>
@endpush

@section('content')
<!-- Home Section -->
<section class="home-section">
    <div class="hero-content">
        <h1>Selamat Datang di Alam Semesta</h1>
        <p>Jelajahi perjalanan saya dalam mengenal keajaiban astronomi dan teknologi</p>
        <a href="{{ route('activities.contact') }}" class="cta-button">Lihat lainya 🚀</a>
    </div>
    <div class="planet" onclick="planetClick()"></div>
</section>

<!-- About Section -->
<section class="about-section">
    <div class="profile-image">
        <div class="profile-placeholder">👨‍🚀</div>
    </div>
    <div class="about-content">
        <h2 class="section-title" style="text-align: left;">Data Diri</h2>
        <p><strong>🏷️ Nama:</strong> Lukman Kakap</p>
        <p><strong>💼 Profesi:</strong> Mahasigma</p>
        <p><strong>📍 Lokasi:</strong> Wonosobo, Jawa Tengah, Indonesia</p>
        <p><strong>📧 Email:</strong> ijazahjokowe@gmail.com</p>
        <p><strong>🎯 Minat:</strong> Membuka 19 juta lapangan pekerjaan</p>
        <p><strong>💻 Tech Stack:</strong> Laravel, Python, HTML5, CSS</p>
        <p><strong>🗣️ Bahasa:</strong> Indonesia (Native), English (Intermediate)</p>

        <div class="description">
            <p>🌟 Saya adalah seorang Mahasigma yang memiliki passion mendalam terhadap astronomi, teknologi, video game, dan graphic art.</p>
            <p>🔭 Kombinasi antara programming dan wonder dari astronomi membentuk perspektif unik dalam pekerjaan.</p>
        </div>
    </div>
</section>
@endsection

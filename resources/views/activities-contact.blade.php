@extends('layouts.app')

@section('title', 'Aktivitas & Kontak - Portfolio Astronomi')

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

    .activity-card1 {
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

    /* Form validation errors */
    .error {
        color: #ff6b6b;
        font-size: 0.9em;
        margin-top: 5px;
    }

    .form-group.has-error input,
    .form-group.has-error textarea {
        border-color: #ff6b6b;
    }

    /* Loading state */
    .loading {
        opacity: 0.7;
        pointer-events: none;
    }

    .loading .cta-button {
        background: #666;
    }

    /* Success animation */
    @keyframes success {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    .success-animation {
        animation: success 0.6s ease;
    }

</style>
@endpush


@section('content')
<section class="activities-section">
    <h2 class="text-center text-2xl font-bold">Minat</h2>
    
    <div class="activities-grid">
        <div class="activity-card" onclick="animateCard(this)">
            <span class="activity-icon">🌍</span>
            <h3>Web Development</h3>
            <p>Mengembangkan aplikasi web modern menggunakan Laravel, PHP, dan teknologi frontend terkini. Menciptakan pengalaman user yang luar biasa.</p>
        </div>
        <div class="activity-card" onclick="animateCard(this)">
            <span class="activity-icon">🔭</span>
            <h3>Observasi Astronomi</h3>
            <p>Melakukan pengamatan benda langit dan astrofotografi. Mendokumentasikan keindahan alam semesta.</p>
        </div>
        <div class="activity-card" onclick="animateCard(this)">
            <span class="activity-icon">🚀</span>
            <h3>Technology and learning</h3>
            <p>Terus mempelajari perkembangan terbaru dari berbagai platform</p>
        </div>

<section class="contact-section">
    <h2 class="text-center text-2xl font-bold">Hubungi Saya</h2>
    
    <form class="contact-form" action="{{ route('send.contact') }}" method="POST">
        @csrf
        <div class="form-group {{ $errors->has('name') ? 'has-error' : '' }}">
            <label for="name">Nama</label>
            <input type="text" id="name" name="name" placeholder="Masukkan nama Anda" value="{{ old('name') }}" required>
            @if($errors->has('name'))
                <div class="error">{{ $errors->first('name') }}</div>
            @endif
        </div>
        
        <div class="form-group {{ $errors->has('email') ? 'has-error' : '' }}">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="email@domain.com" value="{{ old('email') }}" required>
            @if($errors->has('email'))
                <div class="error">{{ $errors->first('email') }}</div>
            @endif
        </div>
        
        <div class="form-group {{ $errors->has('subject') ? 'has-error' : '' }}">
            <label for="subject">Subjek</label>
            <input type="text" id="subject" name="subject" placeholder="Topik pesan Anda" value="{{ old('subject') }}" required>
            @if($errors->has('subject'))
                <div class="error">{{ $errors->first('subject') }}</div>
            @endif
        </div>
        
        <div class="form-group {{ $errors->has('message') ? 'has-error' : '' }}">
            <label for="message">Pesan</label>
            <textarea id="message" name="message" rows="5" placeholder="Tulis pesan Anda di sini..." required>{{ old('message') }}</textarea>
            @if($errors->has('message'))
                <div class="error">{{ $errors->first('message') }}</div>
            @endif
        </div>
        
        <div style="text-align: center;">
            <button type="submit" class="cta-button" id="submitBtn">Kirim Pesan 📡</button>
    </form>
</section>
@endsection

</script>
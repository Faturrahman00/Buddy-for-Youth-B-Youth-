<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="theme-color" content="#0F253B">
  
  @php
    $isRegister = ($mode ?? 'login') === 'register' 
      || old('name') 
      || $errors->has('name') 
      || $errors->has('jenis_kelamin')
      || $errors->has('asal_sekolah') 
      || $errors->has('kelas') 
      || $errors->has('password_confirmation');
  @endphp

  <title id="pageTitle">{{ $isRegister ? 'Daftar Akun — B-Youth | Buddy for Youth' : 'Masuk — B-Youth | Buddy for Youth' }}</title>
  <meta name="description" content="Masuk atau daftarkan akun ke portal B-Youth untuk mengakses bimbingan karier AI, asesmen minat bakat, dan konseling psikologi.">

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="{{ asset('foto/logo.png') }}">
  <link rel="shortcut icon" type="image/png" href="{{ asset('foto/logo.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('foto/logo.png') }}">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

  <!-- Stylesheet -->
  <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
  <link rel="stylesheet" href="{{ asset('css/byouth-dialog.css') }}">
  <link rel="stylesheet" href="{{ asset('css/byouth-responsive.css') }}">
  <style>
    /* Sembunyikan ikon mata bawaan browser agar tidak bertumpuk */
    input[type="password"]::-ms-reveal,
    input[type="password"]::-ms-clear,
    input::-ms-reveal,
    input::-ms-clear {
      display: none !important;
      width: 0 !important;
      height: 0 !important;
      pointer-events: none !important;
    }
  </style>
</head>
<body>

<!-- Preloader -->
@include('components.preloader')

<!-- Split Auth Wrapper with Dynamic Sliding Animation -->
<div class="auth-split-wrapper {{ $isRegister ? 'auth-mode-register' : '' }}" id="authWrapper">
  
  <!-- HERO SIDE (Sliding Decorative Panel) -->
  <div class="auth-hero-side" id="authHeroSide">
    <!-- Glowing Ambient Orbs -->
    <div class="hero-glow-orb hero-orb-1"></div>
    <div class="hero-glow-orb hero-orb-2"></div>
    <div class="hero-glow-orb hero-orb-3"></div>

    <div class="hero-content">
      <!-- Top Brand -->
      <a href="{{ route('home') }}" class="hero-brand" title="B-Youth Beranda">
        <div class="hero-brand-logo" style="background:transparent; box-shadow:none;">
          <img src="{{ asset('foto/logo.png') }}" alt="Logo B-Youth" style="width:38px; height:38px; object-fit:contain;">
        </div>
        <span class="hero-brand-name">B-<span>Youth</span></span>
      </a>

      <!-- HERO BODY STAGE (Crossfading Content between Login & Register) -->
      <div class="hero-body-stage">
        
        <!-- 1. Hero Content for LOGIN -->
        <div class="hero-body-panel hero-body-login" id="heroBodyLogin">
          <h1 class="hero-headline hero-anim-item hero-anim-1">
            Temukan program studi <span class="highlight">yang tepat.</span>
          </h1>
          <p class="hero-description hero-anim-item hero-anim-2">
            Platform bimbingan dan konseling untuk membantu menentukan pilihan program studi masa depanmu.
          </p>

          <div class="hero-feature-list">
            <!-- 1. Kecocokan Program Studi -->
            <div class="hero-feature-pill hero-anim-item hero-anim-3">
              <div class="pill-icon-box">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="12" cy="12" r="10"></circle>
                  <circle cx="12" cy="12" r="6"></circle>
                  <circle cx="12" cy="12" r="2"></circle>
                </svg>
              </div>
              <div class="pill-text">
                <span class="pill-title">Kecocokan Program Studi</span>
                <span class="pill-subtitle">Pencocokan program studi sesuai minat &amp; potensi</span>
              </div>
              <span class="pill-dot"></span>
            </div>

            <!-- 2. Asesmen Minat Bakat -->
            <div class="hero-feature-pill hero-anim-item hero-anim-4">
              <div class="pill-icon-box">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M9 11l3 3L22 4"></path>
                  <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                </svg>
              </div>
              <div class="pill-text">
                <span class="pill-title">Asesmen Minat Bakat</span>
                <span class="pill-subtitle">Pemetaan potensi dan gaya belajar</span>
              </div>
              <span class="pill-dot"></span>
            </div>

            <!-- 3. Layanan Konseling -->
            <div class="hero-feature-pill hero-anim-item hero-anim-5">
              <div class="pill-icon-box">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                  <path d="M12 7v6"></path>
                  <path d="M9 10h6"></path>
                </svg>
              </div>
              <div class="pill-text">
                <span class="pill-title">Layanan Konseling</span>
                <span class="pill-subtitle">Bimbingan langsung dengan psikolog</span>
              </div>
              <span class="pill-dot"></span>
            </div>
          </div>
        </div>

        <!-- 2. Hero Content for REGISTER -->
        <div class="hero-body-panel hero-body-register" id="heroBodyRegister">
          <h1 class="hero-headline hero-anim-item hero-anim-1">
            Kenali potensi dirimu <span class="highlight">sejak dini.</span>
          </h1>
          <p class="hero-description hero-anim-item hero-anim-2">
            Dapatkan gambaran jelas mengenai minat, bakat, serta pilihan program studi yang tepat melalui analisis cerdas dan bimbingan psikolog.
          </p>

          <div class="hero-feature-list">
            <!-- 1. Rekomendasi Program Studi -->
            <div class="hero-feature-pill hero-anim-item hero-anim-3">
              <div class="pill-icon-box">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"></path>
                </svg>
              </div>
              <div class="pill-text">
                <span class="pill-title">Rekomendasi Program Studi</span>
                <span class="pill-subtitle">Analisis minat bakat untuk pemilihan program studi</span>
              </div>
              <span class="pill-dot"></span>
            </div>

            <!-- 2. Pendampingan Profesional -->
            <div class="hero-feature-pill hero-anim-item hero-anim-4">
              <div class="pill-icon-box">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                  <circle cx="9" cy="7" r="4"></circle>
                  <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                  <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
              </div>
              <div class="pill-text">
                <span class="pill-title">Pendampingan Profesional</span>
                <span class="pill-subtitle">Bimbingan terarah bersama psikolog</span>
              </div>
              <span class="pill-dot"></span>
            </div>
          </div>
        </div>

      </div>

      <div class="hero-footer-note">
        Buddy for Youth &bull; Platform Bimbingan &amp; Rekomendasi Program Studi
      </div>
    </div>
  </div>

  <!-- FORM SIDE (Sliding Form Container) -->
  <div class="auth-form-side" id="authFormSide">
    <div class="auth-card-stage">
      
      <!-- ========================================================
           1. LOGIN FORM CARD
           ======================================================== -->
      <div class="auth-form-card auth-card-login" id="loginCard">
        
        <!-- Card Top Navigation -->
        <div class="card-top-nav">
          <a href="{{ route('home') }}" class="form-back-btn" title="Kembali ke Beranda">
            <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
              <line x1="19" y1="12" x2="5" y2="12"></line>
              <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            Kembali ke Beranda
          </a>
          <a href="{{ route('home') }}" class="mobile-brand-pill" title="B-Youth Beranda">
            <img src="{{ asset('foto/logo.png') }}" alt="Logo B-Youth">
            <span>B-<span>Youth</span></span>
          </a>
        </div>

        <!-- Form Header -->
        <div class="form-header-box">
          <h2 class="form-main-title">Selamat Datang</h2>
          <p class="form-sub-title">Masukkan akun untuk memulai bimbingan &amp; konseling.</p>
        </div>

        <!-- Login Form -->
        <form action="{{ route('login.post') }}" method="POST" class="modern-auth-form" id="loginForm">
          @csrf

          <!-- Email -->
          <div class="input-field-group">
            <label class="input-label" for="loginEmail">Email</label>
            <div class="input-with-icon">
              <span class="input-icon-start">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                  <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                </svg>
              </span>
              <input 
                type="email" 
                id="loginEmail" 
                name="email" 
                value="{{ old('email') }}"
                class="modern-input" 
                placeholder="Masukkan email Anda" 
                required 
                autocomplete="email"
                autofocus
              >
            </div>
          </div>

          <!-- Kata Sandi -->
          <div class="input-field-group">
            <label class="input-label" for="loginPassword">Kata Sandi</label>
            <div class="input-with-icon">
              <span class="input-icon-start">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                  <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
              </span>
              <input 
                type="password" 
                id="loginPassword" 
                name="password" 
                class="modern-input has-right-toggle" 
                placeholder="Masukkan kata sandi" 
                required 
                autocomplete="current-password"
              >
              <button type="button" class="btn-eye-toggle" onclick="togglePasswordVisibility('loginPassword', this)" aria-label="Lihat kata sandi">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                  <circle cx="12" cy="12" r="3"></circle>
                </svg>
              </button>
            </div>
          </div>

          <!-- Options: Remember Me & Forgot Password -->
          <div class="form-options-row">
            <label class="remember-checkbox">
              <input type="checkbox" name="remember" id="rememberMe">
              <span>Ingat saya</span>
            </label>
            <a href="#" class="forgot-password-link" onclick="event.preventDefault(); showForgotPasswordModal();">
              Lupa kata sandi?
            </a>
          </div>

          <!-- Submit Button -->
          <button type="submit" class="btn-modern-primary" id="btnSubmitLogin">
            Masuk ke Dashboard
          </button>
        </form>

        <!-- Bottom Switch to Register -->
        <div class="auth-bottom-switch">
          <span>Belum memiliki akun?</span>
          <a href="{{ route('register') }}" class="btn-switch-auth" data-target="register" title="Buka formulir pendaftaran akun baru">
            <span>Daftar Sekarang</span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <path d="M5 12h14M12 5l7 7-7 7"/>
            </svg>
          </a>
        </div>

      </div>

      <!-- ========================================================
           2. REGISTER FORM CARD
           ======================================================== -->
      <div class="auth-form-card auth-card-register" id="registerCard">
        
        <!-- Card Top Navigation -->
        <div class="card-top-nav">
          <a href="{{ route('home') }}" class="form-back-btn" title="Kembali ke Beranda">
            <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
              <line x1="19" y1="12" x2="5" y2="12"></line>
              <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            Kembali ke Beranda
          </a>
          <a href="{{ route('home') }}" class="mobile-brand-pill" title="B-Youth Beranda">
            <img src="{{ asset('foto/logo.png') }}" alt="Logo B-Youth">
            <span>B-<span>Youth</span></span>
          </a>
        </div>

        <!-- Form Header -->
        <div class="form-header-box">
          <h2 class="form-main-title">Buat Akun</h2>
          <p class="form-sub-title">Lengkapi formulir di bawah untuk mendaftar akun baru.</p>
        </div>

        <!-- Register Form -->
        <form action="{{ route('register.post') }}" method="POST" class="modern-auth-form" id="registerForm" novalidate>
          @csrf

          <!-- Nama Lengkap -->
          <div class="input-field-group">
            <label class="input-label" for="regName">Nama Lengkap</label>
            <div class="input-with-icon">
              <span class="input-icon-start">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                  <circle cx="12" cy="7" r="4"></circle>
                </svg>
              </span>
              <input 
                type="text" 
                id="regName" 
                name="name" 
                value="{{ old('name') }}"
                maxlength="100"
                class="modern-input @error('name') is-invalid @enderror" 
                placeholder="Masukkan Nama Anda" 
                autocomplete="name"
              >
            </div>
            @error('name')
              <div class="input-error-msg">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12"/><line x1="12" y1="16" x2="12.01"/></svg>
                <span>{{ $message }}</span>
              </div>
            @enderror
          </div>

          <!-- Email -->
          <div class="input-field-group">
            <label class="input-label" for="regEmail">Email</label>
            <div class="input-with-icon">
              <span class="input-icon-start">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                  <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                </svg>
              </span>
              <input 
                type="email" 
                id="regEmail" 
                name="email" 
                value="{{ old('email') }}"
                maxlength="100"
                class="modern-input @error('email') is-invalid @enderror" 
                placeholder="Masukkan Email Anda" 
                autocomplete="email"
              >
            </div>
            @error('email')
              <div class="input-error-msg">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12"/><line x1="12" y1="16" x2="12.01"/></svg>
                <span>{{ $message }}</span>
              </div>
            @enderror
          </div>

          <!-- Grid 2: Jenis Kelamin & Kelas -->
          <div class="field-grid-2">
            <div class="input-field-group">
              <label class="input-label" for="regJK">Jenis Kelamin</label>
              <div class="input-with-icon">
                <span class="input-icon-start">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="7" r="4"></circle>
                    <path d="M6 21v-2a6 6 0 0 1 12 0v2"></path>
                  </svg>
                </span>
                <select id="regJK" name="jenis_kelamin" class="modern-input @error('jenis_kelamin') is-invalid @enderror">
                  <option value="" disabled {{ old('jenis_kelamin') ? '' : 'selected' }}>Pilih Jenis Kelamin</option>
                  <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                  <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
              </div>
              @error('jenis_kelamin')
                <div class="input-error-msg">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12"/><line x1="12" y1="16" x2="12.01"/></svg>
                  <span>{{ $message }}</span>
                </div>
              @enderror
            </div>

            <div class="input-field-group">
              <label class="input-label" for="regKelas">Kelas</label>
              <div class="input-with-icon">
                <span class="input-icon-start">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                    <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                  </svg>
                </span>
                <select id="regKelas" name="kelas" class="modern-input @error('kelas') is-invalid @enderror">
                  <option value="" disabled {{ old('kelas') ? '' : 'selected' }}>Pilih Kelas</option>
                  <option value="10" {{ old('kelas') == '10' ? 'selected' : '' }}>Kelas 10</option>
                  <option value="11" {{ old('kelas') == '11' ? 'selected' : '' }}>Kelas 11</option>
                  <option value="12" {{ old('kelas') == '12' ? 'selected' : '' }}>Kelas 12</option>
                </select>
              </div>
              @error('kelas')
                <div class="input-error-msg">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12"/><line x1="12" y1="16" x2="12.01"/></svg>
                  <span>{{ $message }}</span>
                </div>
              @enderror
            </div>
          </div>

          <!-- Asal Sekolah -->
          <div class="input-field-group">
            <label class="input-label" for="regSekolah">Asal Sekolah</label>
            <div class="input-with-icon">
              <span class="input-icon-start">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M3 21h18"></path>
                  <path d="M5 21V7l7-4 7 4v14"></path>
                  <path d="M9 10h1"></path>
                  <path d="M9 14h1"></path>
                  <path d="M14 10h1"></path>
                  <path d="M14 14h1"></path>
                </svg>
              </span>
              <input 
                type="text" 
                id="regSekolah" 
                name="asal_sekolah" 
                value="{{ old('asal_sekolah') }}"
                maxlength="100"
                class="modern-input @error('asal_sekolah') is-invalid @enderror" 
                placeholder="SMA / SMK / MA" 
              >
            </div>
            @error('asal_sekolah')
              <div class="input-error-msg">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12"/><line x1="12" y1="16" x2="12.01"/></svg>
                <span>{{ $message }}</span>
              </div>
            @enderror
          </div>

          <!-- Grid 2: Kata Sandi & Konfirmasi Sandi -->
          <div class="field-grid-2">
            <div class="input-field-group">
              <label class="input-label" for="regPassword">Kata Sandi</label>
              <div class="input-with-icon">
                <span class="input-icon-start">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                  </svg>
                </span>
                <input 
                  type="password" 
                  id="regPassword" 
                  name="password" 
                  class="modern-input has-right-toggle @error('password') is-invalid @enderror" 
                  placeholder="Min. 8 karakter" 
                  autocomplete="new-password"
                >
                <button type="button" class="btn-eye-toggle" onclick="togglePasswordVisibility('regPassword', this)" aria-label="Lihat kata sandi">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                  </svg>
                </button>
              </div>
              @error('password')
                <div class="input-error-msg">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12"/><line x1="12" y1="16" x2="12.01"/></svg>
                  <span>{{ $message }}</span>
                </div>
              @enderror
            </div>

            <div class="input-field-group">
              <label class="input-label" for="regPasswordConfirm">Konfirmasi Sandi</label>
              <div class="input-with-icon">
                <span class="input-icon-start">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                  </svg>
                </span>
                <input 
                  type="password" 
                  id="regPasswordConfirm" 
                  name="password_confirmation" 
                  class="modern-input has-right-toggle @error('password_confirmation') is-invalid @enderror" 
                  placeholder="Ulangi kata sandi" 
                  autocomplete="new-password"
                >
                <button type="button" class="btn-eye-toggle" onclick="togglePasswordVisibility('regPasswordConfirm', this)" aria-label="Lihat konfirmasi kata sandi">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                  </svg>
                </button>
              </div>
              @error('password_confirmation')
                <div class="input-error-msg">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12"/><line x1="12" y1="16" x2="12.01"/></svg>
                  <span>{{ $message }}</span>
                </div>
              @enderror
            </div>
          </div>

          <!-- Submit Button -->
          <button type="submit" class="btn-modern-primary" id="btnSubmitRegister">
            Daftar Akun
          </button>
        </form>

        <!-- Bottom Switch to Login -->
        <div class="auth-bottom-switch">
          <span>Sudah memiliki akun?</span>
          <a href="{{ route('login') }}" class="btn-switch-auth" data-target="login" title="Buka formulir masuk ke dashboard">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="transform: rotate(180deg);">
              <path d="M5 12h14M12 5l7 7-7 7"/>
            </svg>
            <span>Masuk</span>
          </a>
        </div>

      </div>

    </div>
  </div>

</div>

<!-- Interactive Scripts & Dynamic Slider Controller -->
<script>
  // -------------------------------------------------------------
  // Dynamic Form Switching & Smooth Sliding Controller
  // -------------------------------------------------------------
  const authWrapper = document.getElementById('authWrapper');
  const pageTitle = document.getElementById('pageTitle');
  let isTransitioning = false;

  function switchAuthMode(targetMode, pushHistory = true) {
    if (!authWrapper || isTransitioning) return;

    const isCurrentlyRegister = authWrapper.classList.contains('auth-mode-register');
    if ((targetMode === 'register' && isCurrentlyRegister) || (targetMode === 'login' && !isCurrentlyRegister)) {
      return;
    }

    // Pada perangkat mobile (HP <= 860px): Beralih langsung tanpa animasi (seperti tampilan dulu)
    const isMobile = window.innerWidth <= 860;
    if (isMobile) {
      if (targetMode === 'register') {
        authWrapper.classList.remove('dir-to-login', 'dir-to-register');
        authWrapper.classList.add('auth-mode-register');
        if (pageTitle) pageTitle.textContent = 'Daftar Akun — B-Youth | Buddy for Youth';
        if (pushHistory && window.history && window.history.pushState) {
          history.pushState({ mode: 'register' }, '', '{{ route('register') }}');
        }
        window.scrollTo({ top: 0, behavior: 'instant' });
        const firstRegInput = document.getElementById('regName');
        if (firstRegInput) {
          try { firstRegInput.focus({ preventScroll: true }); } catch (err) { firstRegInput.focus(); }
        }
      } else {
        authWrapper.classList.remove('dir-to-register', 'dir-to-login');
        authWrapper.classList.remove('auth-mode-register');
        if (pageTitle) pageTitle.textContent = 'Masuk — B-Youth | Buddy for Youth';
        if (pushHistory && window.history && window.history.pushState) {
          history.pushState({ mode: 'login' }, '', '{{ route('login') }}');
        }
        window.scrollTo({ top: 0, behavior: 'instant' });
        const firstLoginInput = document.getElementById('loginEmail');
        if (firstLoginInput) {
          try { firstLoginInput.focus({ preventScroll: true }); } catch (err) { firstLoginInput.focus(); }
        }
      }
      return;
    }

    isTransitioning = true;

    if (targetMode === 'register') {
      authWrapper.classList.remove('dir-to-login');
      authWrapper.classList.add('dir-to-register');
      authWrapper.classList.add('auth-mode-register');
      if (pageTitle) pageTitle.textContent = 'Daftar Akun — B-Youth | Buddy for Youth';
      if (pushHistory && window.history && window.history.pushState) {
        history.pushState({ mode: 'register' }, '', '{{ route('register') }}');
      }
      setTimeout(() => {
        const firstRegInput = document.getElementById('regName');
        if (firstRegInput) {
          try { firstRegInput.focus({ preventScroll: true }); } catch (err) { firstRegInput.focus(); }
        }
        isTransitioning = false;
        authWrapper.classList.remove('dir-to-register');
      }, 850);
    } else {
      authWrapper.classList.remove('dir-to-register');
      authWrapper.classList.add('dir-to-login');
      authWrapper.classList.remove('auth-mode-register');
      if (pageTitle) pageTitle.textContent = 'Masuk — B-Youth | Buddy for Youth';
      if (pushHistory && window.history && window.history.pushState) {
        history.pushState({ mode: 'login' }, '', '{{ route('login') }}');
      }
      setTimeout(() => {
        const firstLoginInput = document.getElementById('loginEmail');
        if (firstLoginInput) {
          try { firstLoginInput.focus({ preventScroll: true }); } catch (err) { firstLoginInput.focus(); }
        }
        isTransitioning = false;
        authWrapper.classList.remove('dir-to-login');
      }, 850);
    }
  }

  // Intercept click on switch links
  document.querySelectorAll('.btn-switch-auth').forEach(btn => {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      const target = this.getAttribute('data-target') || (this.textContent.toLowerCase().includes('masuk') ? 'login' : 'register');
      switchAuthMode(target, true);
    });
  });

  // Handle browser Back / Forward navigation
  window.addEventListener('popstate', function(e) {
    if (window.location.pathname.includes('register')) {
      switchAuthMode('register', false);
    } else {
      switchAuthMode('login', false);
    }
  });

  // -------------------------------------------------------------
  // Password Visibility Toggles
  // -------------------------------------------------------------
  function togglePasswordVisibility(inputId, btn) {
    const input = document.getElementById(inputId);
    if (!input) return;
    const isPassword = input.type === 'password';
    input.type = isPassword ? 'text' : 'password';

    if (isPassword) {
      btn.innerHTML = `
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
          <line x1="1" y1="1" x2="23" y2="23"></line>
        </svg>
      `;
    } else {
      btn.innerHTML = `
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
          <circle cx="12" cy="12" r="3"></circle>
        </svg>
      `;
    }
  }

  // -------------------------------------------------------------
  // Forgot Password Modal
  // -------------------------------------------------------------
  function showForgotPasswordModal() {
    if (typeof Swal !== 'undefined') {
      Swal.fire({
        icon: 'info',
        title: 'Pengaturan Ulang Kata Sandi',
        html: '<div style="font-size:14px; color:#475569; line-height:1.6; text-align:left; padding:4px 0;"><p style="margin-bottom:10px;">Untuk menjaga keamanan data asesmen dan privasi bimbingan, pembaruan kata sandi diverifikasi melalui pihak sekolah.</p><p style="margin:0;">Silakan hubungi <strong>Admin B-Youth</strong> atau guru Bimbingan Konseling (BK) di sekolah Anda untuk mengatur ulang kata sandi akun Anda.</p></div>',
        confirmButtonText: 'Saya Mengerti',
        confirmButtonColor: '#30618C',
        customClass: {
          popup: 'byouth-swal-modal'
        }
      });
    } else {
      alert('Silakan hubungi admin B-Youth untuk pengaturan ulang kata sandi.');
    }
  }

  // -------------------------------------------------------------
  // Dynamic Select placeholder color handler
  // -------------------------------------------------------------
  const selectJK = document.getElementById('regJK');
  if (selectJK) {
    function updateJKColor() {
      if (!selectJK.value) {
        selectJK.style.color = '#94A3B8';
      } else {
        selectJK.style.color = '#0F172A';
      }
    }
    selectJK.addEventListener('change', updateJKColor);
    updateJKColor();
  }

  const selectKelas = document.getElementById('regKelas');
  if (selectKelas) {
    function updateSelectColor() {
      if (!selectKelas.value) {
        selectKelas.style.color = '#94A3B8';
      } else {
        selectKelas.style.color = '#0F172A';
      }
    }
    selectKelas.addEventListener('change', updateSelectColor);
    updateSelectColor();
  }

  // Clear validation error on input
  document.querySelectorAll('.modern-input').forEach(inp => {
    const clearError = () => {
      inp.classList.remove('is-invalid');
      const errEl = inp.closest('.input-field-group')?.querySelector('.input-error-msg');
      if (errEl) errEl.remove();
    };
    inp.addEventListener('input', clearError);
    inp.addEventListener('change', clearError);
  });

  // -------------------------------------------------------------
  // Client-side validation on Register form submit
  // -------------------------------------------------------------
  const regForm = document.getElementById('registerForm');
  if (regForm) {
    regForm.addEventListener('submit', function(e) {
      document.querySelectorAll('.client-error-msg').forEach(el => el.remove());
      document.querySelectorAll('.modern-input.is-invalid').forEach(el => el.classList.remove('is-invalid'));

      const nameInput = document.getElementById('regName');
      const emailInput = document.getElementById('regEmail');
      const jkInput = document.getElementById('regJK');
      const sekolahInput = document.getElementById('regSekolah');
      const kelasInput = document.getElementById('regKelas');
      const pwdInput = document.getElementById('regPassword');
      const pwdConfirmInput = document.getElementById('regPasswordConfirm');

      let errors = [];

      function addFieldError(input, msg) {
        if (!input) return;
        input.classList.add('is-invalid');
        const parent = input.closest('.input-field-group');
        if (parent && !parent.querySelector('.input-error-msg')) {
          const errDiv = document.createElement('div');
          errDiv.className = 'input-error-msg client-error-msg';
          errDiv.innerHTML = `
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
              <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12"/><line x1="12" y1="16" x2="12.01"/>
            </svg>
            <span>${msg}</span>
          `;
          parent.appendChild(errDiv);
        }
        errors.push({ input, msg });
      }

      if (!nameInput.value.trim()) {
        addFieldError(nameInput, 'Nama lengkap wajib diisi.');
      }

      const emailVal = emailInput.value.trim();
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailVal) {
        addFieldError(emailInput, 'Email wajib diisi.');
      } else if (!emailRegex.test(emailVal)) {
        addFieldError(emailInput, 'Format email tidak valid.');
      }

      if (jkInput && !jkInput.value) {
        addFieldError(jkInput, 'Jenis kelamin wajib dipilih.');
      }

      if (!sekolahInput.value.trim()) {
        addFieldError(sekolahInput, 'Asal sekolah wajib diisi.');
      }

      if (!kelasInput.value) {
        addFieldError(kelasInput, 'Kelas wajib dipilih.');
      }

      const pwdVal = pwdInput.value;
      if (!pwdVal) {
        addFieldError(pwdInput, 'Kata sandi wajib diisi.');
      } else if (pwdVal.length < 8) {
        addFieldError(pwdInput, 'Kata sandi minimal 8 karakter.');
      }

      const pwdConfirmVal = pwdConfirmInput.value;
      if (!pwdConfirmVal) {
        addFieldError(pwdConfirmInput, 'Konfirmasi kata sandi wajib diisi.');
      } else if (pwdVal && pwdVal !== pwdConfirmVal) {
        addFieldError(pwdConfirmInput, 'Konfirmasi kata sandi tidak cocok.');
      }

      if (errors.length > 0) {
        e.preventDefault();
        const firstError = errors[0];
        firstError.input.focus();

        if (typeof window.byouthToast === 'function') {
          window.byouthToast({
            type: 'error',
            message: firstError.msg,
            duration: 4000
          });
        }
      }
    });
  }
</script>

<!-- SweetAlert2 & Toast Notifications -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/byouth-dialog.js') }}"></script>

{{-- Flash Messages & Errors → Toast --}}
@if(session('success') || session('error') || session('warning') || session('info') || (isset($errors) && $errors->any()))
<script>
document.addEventListener('DOMContentLoaded', function() {
  @if(session('success'))
    window.byouthToast({ type: 'success', message: @json(session('success')) });
  @endif
  @if(session('error'))
    window.byouthToast({ type: 'error', message: @json(session('error')) });
  @endif
  @if(session('warning'))
    window.byouthToast({ type: 'warning', message: @json(session('warning')) });
  @endif
  @if(session('info'))
    window.byouthToast({ type: 'info', message: @json(session('info')) });
  @endif
  @if(isset($errors) && $errors->any())
    @foreach($errors->all() as $err)
      window.byouthToast({ type: 'error', message: @json($err), duration: 5000 });
    @endforeach
  @endif
});
</script>
@endif

</body>
</html>

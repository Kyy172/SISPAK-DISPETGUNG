@extends('layouts.app')

@section('title', 'Home - DIPETGUNG')

@section('content')
    <section class="dp-hero">
        <div class="dp-container dp-hero-grid">
            <div>
                <h1 class="dp-hero-title">Diagnosa Penyakit Tanaman Jagung</h1>
                <p class="dp-hero-subtitle">
                    Sistem ini mendiagnosa kemungkinan penyakit pada tanaman jagung berdasarkan gejala yang dialami
                    menggunakan metode Forward Chaining dan Certainty Factor.
                </p>
                <a href="{{ route('diagnosa.index') }}" class="dp-btn-outline-light">
                    Get Started
                </a>
            </div>

            <div class="dp-hero-illustration" aria-hidden="true">
                <svg viewBox="0 0 420 300" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- Decorative diagnostic screen -->
                    <rect x="135" y="42" width="160" height="190" rx="14" fill="#E6F4F0" fill-opacity="0.16" stroke="#A7F3D0" stroke-width="2" />
                    <rect x="155" y="68" width="90" height="12" rx="6" fill="#F87171" />
                    <rect x="155" y="92" width="120" height="8" rx="4" fill="#FFFFFF" fill-opacity="0.7" />
                    <rect x="155" y="108" width="100" height="8" rx="4" fill="#FFFFFF" fill-opacity="0.5" />
                    <rect x="155" y="132" width="120" height="72" rx="8" fill="#064E3B" fill-opacity="0.65" />
                    <path d="M170 185 L195 162 L218 174 L255 144" stroke="#FBBF24" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" />
                    <circle cx="255" cy="144" r="5" fill="#FBBF24" />
                    <!-- Corn plant -->
                    <path d="M90 250 C90 190, 92 145, 92 110" stroke="#34D399" stroke-width="6" stroke-linecap="round" />
                    <path d="M90 215 C60 205, 48 182, 55 165 C70 175, 84 195, 90 215 Z" fill="#10B981" />
                    <path d="M92 185 C120 174, 134 150, 126 135 C110 146, 98 166, 92 185 Z" fill="#34D399" />
                    <ellipse cx="92" cy="142" rx="10" ry="22" fill="#FBBF24" />
                    <!-- Farmer / Expert figure -->
                    <circle cx="332" cy="108" r="18" fill="#FDE68A" />
                    <path d="M306 104 C310 86, 354 86, 358 104 Z" fill="#F59E0B" />
                    <rect x="312" y="130" width="40" height="62" rx="14" fill="#DF5438" />
                    <path d="M312 148 L280 128" stroke="#FDE68A" stroke-width="9" stroke-linecap="round" />
                    <rect x="316" y="192" width="12" height="58" rx="6" fill="#0F172A" />
                    <rect x="336" y="192" width="12" height="58" rx="6" fill="#0F172A" />
                    <!-- Ground line -->
                    <line x1="40" y1="252" x2="380" y2="252" stroke="#FFFFFF" stroke-opacity="0.35" stroke-width="3" stroke-linecap="round" />
                </svg>
            </div>
        </div>
    </section>

    <section class="dp-section">
        <div class="dp-container">
            <div class="dp-section-header">
                <h2 class="dp-section-title">Cara Kerja</h2>
                <p class="dp-section-subtitle">
                    Tiga langkah sederhana untuk mendiagnosa penyakit dan hama pada tanaman jagung Anda.
                </p>
            </div>

            <div class="dp-steps-grid">
                <div class="dp-step-card">
                    <span class="dp-step-badge">1</span>
                    <h3>Pilih Gejala</h3>
                    <p>Amati kondisi tanaman jagung di lahan dan pilih gejala yang terlihat dari daftar indikator G1 hingga G36.</p>
                </div>

                <div class="dp-step-card">
                    <span class="dp-step-badge">2</span>
                    <h3>Pilih Keyakinan</h3>
                    <p>Tentukan tingkat keyakinan untuk setiap gejala, mulai dari <strong>Tidak Ada</strong> sampai <strong>Sangat Yakin</strong>.</p>
                </div>

                <div class="dp-step-card">
                    <span class="dp-step-badge">3</span>
                    <h3>Lihat Hasil</h3>
                    <p>Dapatkan hasil diagnosa penyakit utama beserta nilai persentase Certainty Factor, rincian perhitungan, dan riwayat.</p>
                </div>
            </div>
        </div>
    </section>
@endsection

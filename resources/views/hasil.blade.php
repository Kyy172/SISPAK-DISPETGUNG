@extends('layouts.app')

@section('title', 'Hasil Pengolahan Sistem - DIPETGUNG')

@section('content')
    <section class="dp-page-banner">
        <div class="dp-container">
            <h1>Hasil Pengolahan Sistem</h1>
        </div>
    </section>

    <div class="dp-breadcrumb-bar">
        <div class="dp-container">
            <a href="{{ route('home') }}">Home</a>
            <span> / </span>
            @if ($fromHistory)
                <a href="{{ route('riwayat.index') }}">Riwayat</a>
                <span> / </span>
            @endif
            <span>Hasil</span>
        </div>
    </div>

    <section class="dp-section">
        <div class="dp-container">
            @if (session('success'))
                <div class="dp-alert dp-alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @php
                $top = $diagnosis['top_result'];
                $tied = $diagnosis['tied_top_results'] ?? [];
                $calculations = $diagnosis['calculations'] ?? [];
            @endphp

            <div class="dp-tabs" role="tablist" aria-label="Menu hasil diagnosa">
                <a
                    href="{{ $fromHistory ? route('riwayat.show', ['history' => $history, 'tab' => 'hasil']) : route('diagnosa.result', ['tab' => 'hasil']) }}"
                    class="dp-tab-btn {{ $activeTab === 'hasil' ? 'is-active' : '' }}"
                    data-tab-target="hasil"
                    role="tab"
                    aria-selected="{{ $activeTab === 'hasil' ? 'true' : 'false' }}"
                >
                    Hasil Diagnosa
                </a>

                <a
                    href="{{ $fromHistory ? route('riwayat.show', ['history' => $history, 'tab' => 'perhitungan']) : route('diagnosa.result', ['tab' => 'perhitungan']) }}"
                    class="dp-tab-btn {{ $activeTab === 'perhitungan' ? 'is-active' : '' }}"
                    data-tab-target="perhitungan"
                    role="tab"
                    aria-selected="{{ $activeTab === 'perhitungan' ? 'true' : 'false' }}"
                >
                    Perhitungan
                </a>

                <div class="dp-tab-save">
                    @if (! empty($diagnosis['saved_history_id']))
                        <a href="{{ route('riwayat.index') }}" class="dp-btn-secondary">
                            Tersimpan di Riwayat
                        </a>
                    @else
                        <form method="POST" action="{{ route('diagnosa.save') }}" style="display: inline;">
                            @csrf
                            <button type="submit" class="dp-btn-green">
                                Simpan Diagnosa
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            {{-- Tab 1: Hasil Diagnosa --}}
            <div id="tab-panel-hasil" class="dp-card" @style(['display: none;' => $activeTab !== 'hasil'])>
                <div class="dp-result-highlight">
                    <p class="dp-result-lead">
                        Berdasarkan data yang telah diinput yang diolah oleh sistem maka hasil deteksi dengan nilai
                        <strong>{{ $top['formatted_percentage'] }}</strong> menghasilkan penyakit
                    </p>
                    <h2 class="dp-result-disease-name">{{ $top['disease_name'] }}</h2>

                    @if (count($tied) > 1)
                        <p style="margin-top: 0.75rem; color: var(--dp-muted); font-size: 0.9rem;">
                            Catatan: Terdapat beberapa penyakit dengan nilai keyakinan tertinggi yang sama:
                            <strong>{{ implode(', ', array_column($tied, 'disease_name')) }}</strong>.
                        </p>
                    @endif

                    @if (! empty($top['description']) || ! empty($top['solution']))
                        <div class="dp-advice-box">
                            @if (! empty($top['description']))
                                <h3>Deskripsi Penyakit / Hama ({{ $top['disease_code'] }})</h3>
                                <p>{{ $top['description'] }}</p>
                            @endif

                            @if (! empty($top['solution']))
                                <h3>Rekomendasi Penanganan Pakar</h3>
                                <p>{{ $top['solution'] }}</p>
                            @endif
                        </div>
                    @endif

                    @if (count($calculations) > 1)
                        <div style="margin-top: 1.5rem; text-align: left;">
                            <h3 style="font-size: 0.96rem; margin-bottom: 0.6rem;">Ringkasan Kemungkinan Penyakit Lainnya</h3>
                            <div class="dp-table-wrap">
                                <table class="dp-table">
                                    <thead>
                                        <tr>
                                            <th>Kode</th>
                                            <th>Nama Penyakit</th>
                                            <th>Gejala Cocok</th>
                                            <th>Persentase CF</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($calculations as $item)
                                            <tr>
                                                <td><span class="dp-code-pill">{{ $item['disease_code'] }}</span></td>
                                                <td><strong>{{ $item['disease_name'] }}</strong></td>
                                                <td>{{ $item['matched_count'] }} dari {{ $item['total_rule_symptoms'] }} gejala</td>
                                                <td><strong>{{ $item['formatted_percentage'] }}</strong></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    <div style="margin-top: 1.5rem; display: flex; justify-content: center; gap: 0.75rem; flex-wrap: wrap;">
                        <a href="{{ route('diagnosa.index') }}" class="dp-btn-secondary">Diagnosa Ulang</a>
                        <a href="{{ route('riwayat.index') }}" class="dp-btn-secondary">Lihat Riwayat</a>
                    </div>
                </div>
            </div>

            {{-- Tab 2: Perhitungan --}}
            <div id="tab-panel-perhitungan" @style(['display: none;' => $activeTab !== 'perhitungan'])>
                @foreach ($calculations as $calc)
                    <div class="dp-calc-block">
                        <h2>{{ $calc['disease_name'] }}</h2>
                        <div class="dp-card">
                            <div class="dp-table-wrap">
                                <table class="dp-table">
                                    <thead>
                                        <tr>
                                            <th>Nama Gejala</th>
                                            <th style="width: 120px;">CF User</th>
                                            <th style="width: 120px;">CF Pakar</th>
                                            <th style="width: 120px;">CF (H,E)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($calc['evidences'] as $ev)
                                            <tr>
                                                <td>{{ $ev['name'] }} <span style="color: var(--dp-muted);">({{ $ev['code'] }})</span></td>
                                                <td>{{ \App\Services\CertaintyFactorService::formatDecimal($ev['cf_user'], 2) }}</td>
                                                <td>{{ \App\Services\CertaintyFactorService::formatDecimal($ev['cf_expert'], 2) }}</td>
                                                <td>{{ \App\Services\CertaintyFactorService::formatDecimal($ev['cf_he'], 4) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            @if (! empty($calc['combine_steps']))
                                <div class="dp-formula-steps">
                                    <strong>Langkah CF Combine:</strong>
                                    @foreach ($calc['combine_steps'] as $step)
                                        <div>
                                            Tahap {{ $step['step'] }}:
                                            <code>{{ $step['cf_old'] }} + {{ $step['cf_gejala'] }} &times; (1 - {{ $step['cf_old'] }}) = {{ $step['result'] }}</code>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <div class="dp-calc-result-foot">
                                Hasil CF = {{ $calc['formatted_percentage'] }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (function () {
            const tabButtons = document.querySelectorAll('[data-tab-target]');
            const panelHasil = document.getElementById('tab-panel-hasil');
            const panelPerhitungan = document.getElementById('tab-panel-perhitungan');

            tabButtons.forEach(function (button) {
                button.addEventListener('click', function (event) {
                    event.preventDefault();
                    const target = this.getAttribute('data-tab-target');

                    tabButtons.forEach(function (btn) {
                        btn.classList.remove('is-active');
                        btn.setAttribute('aria-selected', 'false');
                    });

                    this.classList.add('is-active');
                    this.setAttribute('aria-selected', 'true');

                    if (target === 'perhitungan') {
                        panelHasil.style.display = 'none';
                        panelPerhitungan.style.display = 'block';
                    } else {
                        panelHasil.style.display = 'block';
                        panelPerhitungan.style.display = 'none';
                    }

                    if (window.history && window.history.replaceState) {
                        window.history.replaceState(null, '', this.href);
                    }
                });
            });
        })();
    </script>
@endpush

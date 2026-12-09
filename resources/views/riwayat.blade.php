@extends('layouts.app')

@section('title', 'Riwayat Diagnosis - DIPETGUNG')

@section('content')
    <section class="dp-section">
        <div class="dp-container">
            <div class="dp-section-header">
                <h1 class="dp-section-title">Riwayat Diagnosis</h1>
                <p class="dp-section-subtitle">Daftar hasil diagnosa penyakit tanaman jagung yang telah disimpan.</p>
            </div>

            @if (session('success'))
                <div class="dp-alert dp-alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="dp-card">
                @if ($histories->isEmpty())
                    <div style="padding: 2.5rem 1.5rem; text-align: center;">
                        <p style="margin: 0 0 1rem; color: var(--dp-muted);">
                            Belum ada riwayat diagnosis yang disimpan.
                        </p>
                        <a href="{{ route('diagnosa.index') }}" class="dp-btn-green">
                            Mulai Diagnosa Sekarang
                        </a>
                    </div>
                @else
                    <div class="dp-table-wrap">
                        <table class="dp-table">
                            <thead>
                                <tr>
                                    <th style="width: 65px;">No</th>
                                    <th style="width: 175px;">Tanggal</th>
                                    <th>Gejala dipilih</th>
                                    <th>Hasil</th>
                                    <th style="width: 120px;">Keyakinan</th>
                                    <th style="width: 170px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($histories as $index => $history)
                                    <tr>
                                        <td>{{ $histories->firstItem() + $index }}</td>
                                        <td>{{ $history->diagnosed_at?->format('d/m/Y H:i') }}</td>
                                        <td>{{ $history->selected_codes }}</td>
                                        <td><strong>{{ $history->top_disease_name }}</strong></td>
                                        <td>
                                            <strong>{{ \App\Services\CertaintyFactorService::formatPercentage($history->top_cf_percentage) }}</strong>
                                        </td>
                                        <td>
                                            <div style="display: flex; gap: 0.45rem; flex-wrap: wrap;">
                                                <a href="{{ route('riwayat.show', $history) }}" class="dp-btn-secondary">
                                                    Lihat
                                                </a>
                                                <form
                                                    method="POST"
                                                    action="{{ route('riwayat.destroy', $history) }}"
                                                    onsubmit="return confirm('Hapus riwayat diagnosis ini?')"
                                                >
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dp-btn-danger">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($histories->hasPages())
                        <div style="padding: 1rem;">
                            {{ $histories->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </section>
@endsection

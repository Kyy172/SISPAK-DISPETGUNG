@extends('layouts.app')

@section('title', 'Diagnosa Sekarang - DIPETGUNG')

@section('content')
    <section class="dp-section">
        <div class="dp-container">
            <div class="dp-section-header">
                <h1 class="dp-section-title">Diagnosa Sekarang</h1>
                <p class="dp-section-subtitle">Pilihlah diagnosa gejala yang dialami tanaman Anda.</p>
            </div>

            @if (session('status'))
                <div class="dp-alert dp-alert-info">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="dp-alert dp-alert-error">
                    <strong>Perhatian:</strong>
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('diagnosa.process') }}" class="dp-card">
                @csrf

                <div class="dp-table-wrap">
                    <table class="dp-table">
                        <thead>
                            <tr>
                                <th style="width: 110px;">Indikator</th>
                                <th>Gejala Yang Dialami</th>
                                <th style="width: 240px;">Tingkat Keyakinan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($symptoms as $symptom)
                                @php
                                    $selectedValue = (string) old("symptoms.{$symptom->code}", '0');
                                @endphp
                                <tr>
                                    <td>
                                        <span class="dp-code-pill">{{ $symptom->code }}</span>
                                    </td>
                                    <td>{{ $symptom->name }}</td>
                                    <td>
                                        <select
                                            name="symptoms[{{ $symptom->code }}]"
                                            aria-label="Tingkat keyakinan untuk {{ $symptom->code }} - {{ $symptom->name }}"
                                            class="dp-select {{ (float) $selectedValue > 0 ? 'is-selected' : '' }}"
                                            data-cf-select
                                        >
                                            @foreach ($uncertainTerms as $value => $label)
                                                <option value="{{ $value }}" @selected((float) $selectedValue === (float) $value)>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div style="padding: 1rem;">
                    <button type="submit" class="dp-btn-primary">
                        Mulai Diagnosa
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('[data-cf-select]').forEach(function (selectEl) {
            selectEl.addEventListener('change', function () {
                if (parseFloat(this.value) > 0) {
                    this.classList.add('is-selected');
                } else {
                    this.classList.remove('is-selected');
                }
            });
        });
    </script>
@endpush

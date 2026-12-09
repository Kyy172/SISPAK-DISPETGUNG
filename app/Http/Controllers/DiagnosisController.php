<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDiagnosisRequest;
use App\Models\DiagnosisHistory;
use App\Models\Symptom;
use App\Services\CertaintyFactorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DiagnosisController extends Controller
{
    public function __construct(private readonly CertaintyFactorService $certaintyFactorService) {}

    /**
     * Render the Home page (Hero + Cara Kerja).
     */
    public function home(): View
    {
        return view('home');
    }

    /**
     * Render the Diagnosis questionnaire page (G1-G36).
     */
    public function index(): View
    {
        $symptoms = Symptom::query()
            ->orderBy('sort_order')
            ->get();

        return view('diagnosa', [
            'symptoms' => $symptoms,
            'uncertainTerms' => CertaintyFactorService::uncertainTerms(),
        ]);
    }

    /**
     * Run Forward Chaining + Certainty Factor diagnosis and redirect to result page.
     */
    public function process(StoreDiagnosisRequest $request): RedirectResponse
    {
        $result = $this->certaintyFactorService->diagnose($request->validated('symptoms'));

        if ($result['top_result'] === null) {
            return back()
                ->withInput()
                ->withErrors(['symptoms' => 'Tidak ada penyakit yang cocok dengan gejala yang dipilih.']);
        }

        $result['diagnosed_at'] = now()->toIso8601String();
        $result['saved_history_id'] = null;

        $request->session()->put('latest_diagnosis', $result);

        return redirect()->route('diagnosa.result');
    }

    /**
     * Render the latest diagnosis result page (Tabs: Hasil Diagnosa, Perhitungan, Simpan Diagnosa).
     */
    public function result(Request $request): View|RedirectResponse
    {
        $diagnosis = $request->session()->get('latest_diagnosis');

        if (! is_array($diagnosis) || empty($diagnosis['top_result'])) {
            return redirect()
                ->route('diagnosa.index')
                ->with('status', 'Silakan pilih gejala tanaman jagung terlebih dahulu untuk melakukan diagnosa.');
        }

        $activeTab = $request->query('tab', 'hasil');

        if (! in_array($activeTab, ['hasil', 'perhitungan'], true)) {
            $activeTab = 'hasil';
        }

        return view('hasil', [
            'diagnosis' => $diagnosis,
            'activeTab' => $activeTab,
            'fromHistory' => false,
            'history' => null,
        ]);
    }

    /**
     * Persist the latest session diagnosis into the diagnosis_histories table.
     */
    public function save(Request $request): RedirectResponse
    {
        $diagnosis = $request->session()->get('latest_diagnosis');

        if (! is_array($diagnosis) || empty($diagnosis['top_result'])) {
            return redirect()
                ->route('diagnosa.index')
                ->with('status', 'Belum ada hasil diagnosa untuk disimpan.');
        }

        if (! empty($diagnosis['saved_history_id'])) {
            return redirect()
                ->route('riwayat.show', $diagnosis['saved_history_id'])
                ->with('success', 'Hasil diagnosa ini sudah tersimpan di riwayat.');
        }

        $top = $diagnosis['top_result'];

        $history = DiagnosisHistory::query()->create([
            'selected_codes' => implode(', ', $diagnosis['selected_codes']),
            'selected_symptoms' => $diagnosis['selected_symptoms'],
            'top_disease_id' => $top['disease_id'] ?? null,
            'top_disease_name' => $top['disease_name'],
            'top_cf_percentage' => $top['cf_percentage'],
            'calculations' => $diagnosis['calculations'],
            'diagnosed_at' => $diagnosis['diagnosed_at'] ?? now(),
        ]);

        $diagnosis['saved_history_id'] = $history->id;
        $request->session()->put('latest_diagnosis', $diagnosis);

        return redirect()
            ->route('riwayat.show', $history)
            ->with('success', 'Diagnosa berhasil disimpan ke Riwayat Diagnosis.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\DiagnosisHistory;
use App\Services\CertaintyFactorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DiagnosisHistoryController extends Controller
{
    /**
     * Display the list of saved diagnosis histories.
     */
    public function index(): View
    {
        $histories = DiagnosisHistory::query()
            ->latest('diagnosed_at')
            ->latest('id')
            ->paginate(15);

        return view('riwayat', [
            'histories' => $histories,
        ]);
    }

    /**
     * Display a saved diagnosis history using the Result & Calculation layout.
     */
    public function show(Request $request, DiagnosisHistory $history): View
    {
        $activeTab = $request->query('tab', 'hasil');

        if (! in_array($activeTab, ['hasil', 'perhitungan'], true)) {
            $activeTab = 'hasil';
        }

        $calculations = $history->calculations ?? [];
        $topResult = $calculations[0] ?? null;
        $tiedTopResults = CertaintyFactorService::extractTiedTopResults($calculations);

        $diagnosis = [
            'selected_codes' => array_values(array_filter(array_map('trim', explode(',', (string) $history->selected_codes)))),
            'selected_symptoms' => $history->selected_symptoms ?? [],
            'calculations' => $calculations,
            'top_result' => $topResult,
            'tied_top_results' => $tiedTopResults,
            'diagnosed_at' => $history->diagnosed_at?->toIso8601String(),
            'saved_history_id' => $history->id,
        ];

        return view('hasil', [
            'diagnosis' => $diagnosis,
            'activeTab' => $activeTab,
            'fromHistory' => true,
            'history' => $history,
        ]);
    }

    /**
     * Delete a saved diagnosis history entry.
     */
    public function destroy(DiagnosisHistory $history): RedirectResponse
    {
        $history->delete();

        return redirect()
            ->route('riwayat.index')
            ->with('success', 'Riwayat diagnosis berhasil dihapus.');
    }
}

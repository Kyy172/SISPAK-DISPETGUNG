<?php

namespace App\Services;

use App\Models\Disease;
use Illuminate\Support\Collection;

class CertaintyFactorService
{
    /**
     * Table 1 Uncertain Term options mapped by CF User value.
     *
     * @return array<string, string>
     */
    public static function uncertainTerms(): array
    {
        return [
            '0' => 'Tidak Ada',
            '0.2' => 'Tidak Tau',
            '0.4' => 'Sedikit Yakin',
            '0.6' => 'Cukup Yakin',
            '0.8' => 'Yakin',
            '1' => 'Sangat Yakin',
        ];
    }

    /**
     * Allowed numeric CF User values from Table 1.
     *
     * @return list<float>
     */
    public static function allowedValues(): array
    {
        return [0.0, 0.2, 0.4, 0.6, 0.8, 1.0];
    }

    /**
     * Format a CF percentage matching the article convention (e.g. 68,32% or 42%).
     */
    public static function formatPercentage(float $percentage): string
    {
        $rounded = round($percentage, 2);

        if (fmod($rounded, 1.0) === 0.0) {
            return ((int) $rounded).'%';
        }

        return number_format($rounded, 2, ',', '.').'%';
    }

    /**
     * Format a decimal CF value without trailing zeros (e.g. 0.40 -> 0.4, 1.00 -> 1).
     */
    public static function formatDecimal(float $value, int $decimals = 4): string
    {
        return rtrim(rtrim(number_format($value, $decimals, '.', ''), '0'), '.');
    }

    /**
     * Extract all calculation entries tied at the highest CF percentage.
     *
     * @param  list<array<string, mixed>>  $calculations
     * @return list<array<string, mixed>>
     */
    public static function extractTiedTopResults(array $calculations): array
    {
        $topResult = $calculations[0] ?? null;

        if ($topResult === null) {
            return [];
        }

        $tied = [];

        foreach ($calculations as $item) {
            if (abs((float) ($item['cf_percentage'] ?? 0) - (float) ($topResult['cf_percentage'] ?? 0)) < 0.001) {
                $tied[] = $item;
            }
        }

        return $tied;
    }

    /**
     * Map a numeric CF User value to its Indonesian Uncertain Term label.
     */
    public function termLabel(float $value): string
    {
        foreach (self::uncertainTerms() as $key => $label) {
            if (abs((float) $key - $value) < 0.0001) {
                return $label;
            }
        }

        return 'Tidak Ada';
    }

    /**
     * Execute Forward Chaining & Certainty Factor diagnosis using the persisted knowledge base.
     *
     * @param  array<string, float|int|string>  $userInputs  Map of symptom code (e.g. "G1") => CF user value
     * @return array{
     *     selected_codes: list<string>,
     *     selected_symptoms: list<array{
     *         code: string,
     *         name: string,
     *         cf_user: float,
     *         term_label: string,
     *         cf_expert: float,
     *         cf_he: float
     *     }>,
     *     calculations: list<array{
     *         disease_id: int|null,
     *         disease_code: string,
     *         disease_name: string,
     *         description: string|null,
     *         solution: string|null,
     *         matched_count: int,
     *         total_rule_symptoms: int,
     *         evidences: list<array{
     *             code: string,
     *             name: string,
     *             cf_user: float,
     *             term_label: string,
     *             cf_expert: float,
     *             cf_he: float
     *         }>,
     *         combine_steps: list<array{
     *             step: int,
     *             cf_old: float,
     *             cf_gejala: float,
     *             result: float
     *         }>,
     *         cf_combine: float,
     *         cf_percentage: float,
     *         formatted_percentage: string
     *     }>,
     *     top_result: array<string, mixed>|null,
     *     tied_top_results: list<array<string, mixed>>
     * }
     */
    public function diagnose(array $userInputs): array
    {
        $diseases = Disease::query()
            ->with('symptoms')
            ->orderBy('sort_order')
            ->get();

        return $this->diagnoseFromDiseases($diseases, $userInputs);
    }

    /**
     * Execute Forward Chaining & Certainty Factor inference over a collection of Disease rules.
     *
     * @param  Collection<int, Disease>  $diseases
     * @param  array<string, float|int|string>  $userInputs
     * @return array{
     *     selected_codes: list<string>,
     *     selected_symptoms: list<array{
     *         code: string,
     *         name: string,
     *         cf_user: float,
     *         term_label: string,
     *         cf_expert: float,
     *         cf_he: float
     *     }>,
     *     calculations: list<array{
     *         disease_id: int|null,
     *         disease_code: string,
     *         disease_name: string,
     *         description: string|null,
     *         solution: string|null,
     *         matched_count: int,
     *         total_rule_symptoms: int,
     *         evidences: list<array{
     *             code: string,
     *             name: string,
     *             cf_user: float,
     *             term_label: string,
     *             cf_expert: float,
     *             cf_he: float
     *         }>,
     *         combine_steps: list<array{
     *             step: int,
     *             cf_old: float,
     *             cf_gejala: float,
     *             result: float
     *         }>,
     *         cf_combine: float,
     *         cf_percentage: float,
     *         formatted_percentage: string
     *     }>,
     *     top_result: array<string, mixed>|null,
     *     tied_top_results: list<array<string, mixed>>
     * }
     */
    public function diagnoseFromDiseases(Collection $diseases, array $userInputs): array
    {
        $normalizedInputs = $this->normalizeInputs($userInputs);
        $selectedSymptoms = [];
        $calculations = [];

        foreach ($diseases as $disease) {
            $evidences = [];

            foreach ($disease->symptoms as $symptom) {
                $cfUser = $normalizedInputs[$symptom->code] ?? 0.0;

                if ($cfUser <= 0.0) {
                    continue;
                }

                // Equation (4): CF gejala = CF[user] * CF[pakar]
                $cfExpert = (float) $symptom->cf_expert;
                $cfHe = round($cfUser * $cfExpert, 10);

                $evidence = [
                    'code' => $symptom->code,
                    'name' => $symptom->name,
                    'cf_user' => $cfUser,
                    'term_label' => $this->termLabel($cfUser),
                    'cf_expert' => $cfExpert,
                    'cf_he' => $cfHe,
                ];

                $evidences[] = $evidence;
                $selectedSymptoms[$symptom->code] = $evidence;
            }

            // Forward Chaining: only fire disease rules that have at least one matched symptom
            if ($evidences === []) {
                continue;
            }

            [$cfCombine, $combineSteps] = $this->combineCertaintyFactors($evidences);
            // Equation (6): CF persentase = CFcombine * 100
            $cfPercentage = round($cfCombine * 100, 2);

            $calculations[] = [
                'disease_id' => $disease->id,
                'disease_code' => $disease->code,
                'disease_name' => $disease->name,
                'description' => $disease->description,
                'solution' => $disease->solution,
                'matched_count' => count($evidences),
                'total_rule_symptoms' => $disease->symptoms->count(),
                'evidences' => $evidences,
                'combine_steps' => $combineSteps,
                'cf_combine' => round($cfCombine, 10),
                'cf_percentage' => $cfPercentage,
                'formatted_percentage' => self::formatPercentage($cfPercentage),
            ];
        }

        usort($calculations, function (array $left, array $right): int {
            if (abs($right['cf_combine'] - $left['cf_combine']) > 0.0000001) {
                return $right['cf_combine'] <=> $left['cf_combine'];
            }

            return $right['matched_count'] <=> $left['matched_count'];
        });

        // Sort selected symptoms naturally by code (G1, G2, ..., G36)
        uksort($selectedSymptoms, static fn (string $a, string $b): int => strnatcmp($a, $b));
        $selectedSymptomsList = array_values($selectedSymptoms);
        $selectedCodes = array_map(static fn (array $item): string => $item['code'], $selectedSymptomsList);

        $topResult = $calculations[0] ?? null;
        $tiedTopResults = self::extractTiedTopResults($calculations);

        return [
            'selected_codes' => $selectedCodes,
            'selected_symptoms' => $selectedSymptomsList,
            'calculations' => $calculations,
            'top_result' => $topResult,
            'tied_top_results' => $tiedTopResults,
        ];
    }

    /**
     * Combine sequential CF(H,E) values using Equation (5): CF combine = CF old + CFgejala * (1 - CFold).
     *
     * @param  list<array{cf_he: float}>  $evidences
     * @return array{0: float, 1: list<array{step: int, cf_old: float, cf_gejala: float, result: float}>}
     */
    private function combineCertaintyFactors(array $evidences): array
    {
        $cfOld = $evidences[0]['cf_he'];
        $steps = [];

        for ($index = 1, $total = count($evidences); $index < $total; $index++) {
            $cfGejala = $evidences[$index]['cf_he'];
            $result = $cfOld + $cfGejala * (1 - $cfOld);

            $steps[] = [
                'step' => $index,
                'cf_old' => round($cfOld, 10),
                'cf_gejala' => round($cfGejala, 10),
                'result' => round($result, 10),
            ];

            $cfOld = $result;
        }

        return [$cfOld, $steps];
    }

    /**
     * Normalize user input keys and keep valid positive CF values.
     *
     * @param  array<string, float|int|string>  $userInputs
     * @return array<string, float>
     */
    private function normalizeInputs(array $userInputs): array
    {
        $normalized = [];

        foreach ($userInputs as $code => $value) {
            $upperCode = strtoupper(trim((string) $code));
            $numeric = (float) $value;

            if ($numeric > 0.0) {
                $normalized[$upperCode] = min(1.0, max(0.0, $numeric));
            }
        }

        return $normalized;
    }
}

<?php

namespace Tests\Feature;

use App\Models\DiagnosisHistory;
use Database\Seeders\KnowledgeBaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DiagnosisFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(KnowledgeBaseSeeder::class);
    }

    public function test_home_page_displays_hero_and_cara_kerja(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('DIPETGUNG.');
        $response->assertSee('Diagnosa Penyakit Tanaman Jagung');
        $response->assertSee('Get Started');
        $response->assertSee('Cara Kerja');
        $response->assertSee('Pilih Gejala');
        $response->assertSee('Pilih Keyakinan');
        $response->assertSee('Lihat Hasil');
    }

    public function test_diagnosa_page_renders_all_36_symptoms(): void
    {
        $response = $this->get(route('diagnosa.index'));

        $response->assertOk();
        $response->assertSee('Diagnosa Sekarang');
        $response->assertSee('G1');
        $response->assertSee('Tanaman menjadi kerdil');
        $response->assertSee('G36');
        $response->assertSee('Terdapat kotoran-kotoran di tongkol jagung');
        $response->assertSee('Sangat Yakin');
    }

    public function test_article_table_4_diagnosis_produces_exact_results_and_can_be_saved_and_managed(): void
    {
        $symptomsPayload = [];
        for ($i = 1; $i <= 36; $i++) {
            $symptomsPayload["G{$i}"] = '0';
        }
        $symptomsPayload['G1'] = '0.4'; // Sedikit Yakin
        $symptomsPayload['G2'] = '0.8'; // Yakin
        $symptomsPayload['G4'] = '0.2'; // Tidak Tau
        $symptomsPayload['G5'] = '0.6'; // Cukup Yakin

        $postResponse = $this->post(route('diagnosa.process'), [
            'symptoms' => $symptomsPayload,
        ]);

        $postResponse->assertRedirect(route('diagnosa.result'));

        $resultResponse = $this->get(route('diagnosa.result'));
        $resultResponse->assertOk();
        $resultResponse->assertSee('68,32%');
        $resultResponse->assertSee('Belalang');
        $resultResponse->assertSee('Bercak Daun');
        $resultResponse->assertSee('42%');
        $resultResponse->assertSee('Hasil CF = 68,32%');
        $resultResponse->assertSee('Hasil CF = 42%');

        // Save to Riwayat Diagnosis
        $saveResponse = $this->post(route('diagnosa.save'));
        $history = DiagnosisHistory::query()->first();

        $this->assertNotNull($history);
        $this->assertSame('Belalang', $history->top_disease_name);
        $this->assertEqualsWithDelta(68.32, $history->top_cf_percentage, 0.01);
        $this->assertSame('G1, G2, G4, G5', $history->selected_codes);

        $saveResponse->assertRedirect(route('riwayat.show', $history));

        // Verify duplicate save does not create a second history record
        $this->post(route('diagnosa.save'))
            ->assertRedirect(route('riwayat.show', $history));
        $this->assertDatabaseCount('diagnosis_histories', 1);

        // Verify Riwayat index lists the saved diagnosis
        $riwayatIndex = $this->get(route('riwayat.index'));
        $riwayatIndex->assertOk();
        $riwayatIndex->assertSee('G1, G2, G4, G5');
        $riwayatIndex->assertSee('Belalang');
        $riwayatIndex->assertSee('68,32%');

        // Verify deleting the history removes it
        $this->delete(route('riwayat.destroy', $history))
            ->assertRedirect(route('riwayat.index'));
        $this->assertDatabaseCount('diagnosis_histories', 0);
    }

    public function test_validation_rejects_all_zero_or_invalid_inputs(): void
    {
        $allZero = [];
        for ($i = 1; $i <= 36; $i++) {
            $allZero["G{$i}"] = '0';
        }

        $this->from(route('diagnosa.index'))
            ->post(route('diagnosa.process'), ['symptoms' => $allZero])
            ->assertRedirect(route('diagnosa.index'))
            ->assertSessionHasErrors('symptoms');

        $this->from(route('diagnosa.index'))
            ->post(route('diagnosa.process'), ['symptoms' => ['G1' => '0.9']])
            ->assertRedirect(route('diagnosa.index'))
            ->assertSessionHasErrors('symptoms.G1');

        $this->from(route('diagnosa.index'))
            ->post(route('diagnosa.process'), ['symptoms' => ['G99' => '0.8']])
            ->assertRedirect(route('diagnosa.index'))
            ->assertSessionHasErrors('symptoms');
    }

    public function test_result_page_without_session_redirects_to_diagnosa(): void
    {
        $this->get(route('diagnosa.result'))
            ->assertRedirect(route('diagnosa.index'));
    }
}

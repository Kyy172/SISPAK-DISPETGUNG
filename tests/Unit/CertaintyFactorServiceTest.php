<?php

namespace Tests\Unit;

use App\Models\Disease;
use App\Models\Symptom;
use App\Services\CertaintyFactorService;
use Illuminate\Support\Collection;
use PHPUnit\Framework\TestCase;

class CertaintyFactorServiceTest extends TestCase
{
    public function test_article_table_4_scenario_matches_68_32_percent_belalang_and_42_percent_bercak_daun(): void
    {
        $belalang = $this->makeDisease(1, 'P1', 'Belalang', [
            ['code' => 'G1', 'name' => 'Tanaman menjadi kerdil', 'cf_expert' => 0.5],
            ['code' => 'G2', 'name' => 'Tidak berbuah', 'cf_expert' => 0.7],
            ['code' => 'G3', 'name' => 'Tongkolnya tidak normal', 'cf_expert' => 0.7],
            ['code' => 'G4', 'name' => 'Daun berklorosis sebagian atau seluruh daun', 'cf_expert' => 0.5],
        ]);

        $bercakDaun = $this->makeDisease(2, 'P2', 'Bercak Daun', [
            ['code' => 'G5', 'name' => 'Tanaman menjadi layu', 'cf_expert' => 0.7],
            ['code' => 'G6', 'name' => 'Permukaan daun berwarna coklat', 'cf_expert' => 0.7],
        ]);

        $service = new CertaintyFactorService;
        $result = $service->diagnoseFromDiseases(
            new Collection([$belalang, $bercakDaun]),
            [
                'G1' => 0.4,
                'G2' => 0.8,
                'G3' => 0,
                'G4' => 0.2,
                'G5' => 0.6,
                'G6' => 0,
            ]
        );

        $this->assertSame(['G1', 'G2', 'G4', 'G5'], $result['selected_codes']);
        $this->assertCount(2, $result['calculations']);

        $top = $result['top_result'];
        $this->assertNotNull($top);
        $this->assertSame('Belalang', $top['disease_name']);
        $this->assertEqualsWithDelta(0.6832, $top['cf_combine'], 0.00001);
        $this->assertSame(68.32, $top['cf_percentage']);
        $this->assertSame('68,32%', $top['formatted_percentage']);
        $this->assertCount(2, $top['combine_steps']);
        $this->assertEqualsWithDelta(0.648, $top['combine_steps'][0]['result'], 0.00001);
        $this->assertEqualsWithDelta(0.6832, $top['combine_steps'][1]['result'], 0.00001);

        $second = $result['calculations'][1];
        $this->assertSame('Bercak Daun', $second['disease_name']);
        $this->assertEqualsWithDelta(0.42, $second['cf_combine'], 0.00001);
        $this->assertSame(42.0, $second['cf_percentage']);
        $this->assertSame('42%', $second['formatted_percentage']);
    }

    public function test_all_zero_inputs_produce_empty_diagnosis(): void
    {
        $belalang = $this->makeDisease(1, 'P1', 'Belalang', [
            ['code' => 'G1', 'name' => 'Tanaman menjadi kerdil', 'cf_expert' => 0.5],
        ]);

        $service = new CertaintyFactorService;
        $result = $service->diagnoseFromDiseases(new Collection([$belalang]), ['G1' => 0]);

        $this->assertSame([], $result['selected_codes']);
        $this->assertSame([], $result['calculations']);
        $this->assertNull($result['top_result']);
    }

    public function test_four_symptoms_combine_and_single_symptom_100_percent(): void
    {
        $hawarDaun = $this->makeDisease(6, 'P6', 'Hawar Daun', [
            ['code' => 'G16', 'name' => 'Bercak kecil berbentuk oval pada daun', 'cf_expert' => 0.6],
            ['code' => 'G17', 'name' => 'Bercak memanjang berbentuk elips', 'cf_expert' => 0.7],
            ['code' => 'G18', 'name' => 'Bercak kering berwarna coklat', 'cf_expert' => 0.8],
            ['code' => 'G19', 'name' => 'Hawar berwarna abu-abu seperti terbakar', 'cf_expert' => 0.4],
        ]);

        $penggerekBatang = $this->makeDisease(10, 'P10', 'Penggerek Batang', [
            ['code' => 'G29', 'name' => 'Tulang daun rusak', 'cf_expert' => 1.0],
        ]);

        $service = new CertaintyFactorService;
        $result = $service->diagnoseFromDiseases(
            new Collection([$hawarDaun, $penggerekBatang]),
            [
                'G16' => 1.0,
                'G17' => 1.0,
                'G18' => 1.0,
                'G19' => 1.0,
                'G29' => 1.0,
            ]
        );

        // G16..G19 combined: 1 - (1-0.6)*(1-0.7)*(1-0.8)*(1-0.4) = 1 - 0.4*0.3*0.2*0.6 = 1 - 0.0144 = 0.9856
        $this->assertSame('Penggerek Batang', $result['top_result']['disease_name']);
        $this->assertSame('100%', $result['top_result']['formatted_percentage']);
        $this->assertSame('Hawar Daun', $result['calculations'][1]['disease_name']);
        $this->assertEqualsWithDelta(0.9856, $result['calculations'][1]['cf_combine'], 0.00001);
        $this->assertSame('98,56%', $result['calculations'][1]['formatted_percentage']);
    }

    public function test_percentage_formatting(): void
    {
        $this->assertSame('68,32%', CertaintyFactorService::formatPercentage(68.32));
        $this->assertSame('42%', CertaintyFactorService::formatPercentage(42.0));
        $this->assertSame('100%', CertaintyFactorService::formatPercentage(100));
        $this->assertSame('50,50%', CertaintyFactorService::formatPercentage(50.5));
    }

    /**
     * Build an in-memory Disease model with attached Symptom relations.
     *
     * @param  list<array{code: string, name: string, cf_expert: float}>  $symptomRows
     */
    private function makeDisease(int $id, string $code, string $name, array $symptomRows): Disease
    {
        $disease = new Disease;
        $disease->id = $id;
        $disease->code = $code;
        $disease->name = $name;

        $symptoms = new Collection(array_map(function (array $row): Symptom {
            $symptom = new Symptom;
            $symptom->code = $row['code'];
            $symptom->name = $row['name'];
            $symptom->cf_expert = $row['cf_expert'];

            return $symptom;
        }, $symptomRows));

        $disease->setRelation('symptoms', $symptoms);

        return $disease;
    }
}

<?php

namespace Database\Seeders;

use App\Models\Disease;
use App\Models\Symptom;
use Illuminate\Database\Seeder;

class KnowledgeBaseSeeder extends Seeder
{
    /**
     * Seed the corn disease & symptom knowledge base based on Tables 2 & 3 of the article.
     */
    public function run(): void
    {
        $symptoms = [
            ['code' => 'G1', 'name' => 'Tanaman menjadi kerdil', 'cf_expert' => 0.50, 'sort_order' => 1],
            ['code' => 'G2', 'name' => 'Tidak berbuah', 'cf_expert' => 0.70, 'sort_order' => 2],
            ['code' => 'G3', 'name' => 'Tongkolnya tidak normal', 'cf_expert' => 0.70, 'sort_order' => 3],
            ['code' => 'G4', 'name' => 'Daun berklorosis sebagian atau seluruh daun', 'cf_expert' => 0.50, 'sort_order' => 4],
            ['code' => 'G5', 'name' => 'Tanaman menjadi layu', 'cf_expert' => 0.70, 'sort_order' => 5],
            ['code' => 'G6', 'name' => 'Permukaan daun berwarna coklat', 'cf_expert' => 0.70, 'sort_order' => 6],
            ['code' => 'G7', 'name' => 'Terdapat titik merah kecoklatan seperti karat', 'cf_expert' => 0.90, 'sort_order' => 7],
            ['code' => 'G8', 'name' => 'Terdapat serbuk berwarna kecoklatan', 'cf_expert' => 0.70, 'sort_order' => 8],
            ['code' => 'G9', 'name' => 'Bengkak besar pada biji-biji tongkol', 'cf_expert' => 0.80, 'sort_order' => 9],
            ['code' => 'G10', 'name' => 'Bagian biji berwarna gelap', 'cf_expert' => 0.60, 'sort_order' => 10],
            ['code' => 'G11', 'name' => 'Masa tepung coklat hitam sampai gelap', 'cf_expert' => 0.80, 'sort_order' => 11],
            ['code' => 'G12', 'name' => 'Daun layu dan kering', 'cf_expert' => 0.60, 'sort_order' => 12],
            ['code' => 'G13', 'name' => 'Pangkal batang berwarna kecoklatan', 'cf_expert' => 0.80, 'sort_order' => 13],
            ['code' => 'G14', 'name' => 'Bagian dalam batang busuk dan rebah', 'cf_expert' => 0.80, 'sort_order' => 14],
            ['code' => 'G15', 'name' => 'Bagian kulit luar tipis', 'cf_expert' => 0.80, 'sort_order' => 15],
            ['code' => 'G16', 'name' => 'Bercak kecil berbentuk oval pada daun', 'cf_expert' => 0.60, 'sort_order' => 16],
            ['code' => 'G17', 'name' => 'Bercak memanjang berbentuk elips', 'cf_expert' => 0.70, 'sort_order' => 17],
            ['code' => 'G18', 'name' => 'Bercak kering berwarna coklat', 'cf_expert' => 0.80, 'sort_order' => 18],
            ['code' => 'G19', 'name' => 'Hawar berwarna abu-abu seperti terbakar', 'cf_expert' => 0.40, 'sort_order' => 19],
            ['code' => 'G20', 'name' => 'Daun berwarna mosaik atau hijau', 'cf_expert' => 0.90, 'sort_order' => 20],
            ['code' => 'G21', 'name' => 'Terdapat garis-garis kekuningan sejajar tulang daun', 'cf_expert' => 0.70, 'sort_order' => 21],
            ['code' => 'G22', 'name' => 'Adanya bekas gigitan pada daun', 'cf_expert' => 1.00, 'sort_order' => 22],
            ['code' => 'G23', 'name' => 'Pucuk daun layu', 'cf_expert' => 0.90, 'sort_order' => 23],
            ['code' => 'G24', 'name' => 'Warna daun dari hijau menjadi kekuningan', 'cf_expert' => 0.80, 'sort_order' => 24],
            ['code' => 'G25', 'name' => 'Batang busuk', 'cf_expert' => 0.90, 'sort_order' => 25],
            ['code' => 'G26', 'name' => 'Batangnya patah dekat permukaan tanah', 'cf_expert' => 0.70, 'sort_order' => 26],
            ['code' => 'G27', 'name' => 'Adanya bekas gigitan pada batang', 'cf_expert' => 0.60, 'sort_order' => 27],
            ['code' => 'G28', 'name' => 'Daun tanaman mudah rusak', 'cf_expert' => 0.60, 'sort_order' => 28],
            ['code' => 'G29', 'name' => 'Tulang daun rusak', 'cf_expert' => 1.00, 'sort_order' => 29],
            ['code' => 'G30', 'name' => 'Daun menjadi transparan', 'cf_expert' => 0.80, 'sort_order' => 30],
            ['code' => 'G31', 'name' => 'Daun berlubang atau sisa tulang-tulangnya saja', 'cf_expert' => 0.50, 'sort_order' => 31],
            ['code' => 'G32', 'name' => 'Lubang gorokan pada batang', 'cf_expert' => 0.70, 'sort_order' => 32],
            ['code' => 'G33', 'name' => 'Batang mudah patah', 'cf_expert' => 0.60, 'sort_order' => 33],
            ['code' => 'G34', 'name' => 'Rusaknya tongkol', 'cf_expert' => 1.00, 'sort_order' => 34],
            ['code' => 'G35', 'name' => 'Ada ulat di tongkol', 'cf_expert' => 0.80, 'sort_order' => 35],
            ['code' => 'G36', 'name' => 'Terdapat kotoran-kotoran di tongkol jagung', 'cf_expert' => 0.50, 'sort_order' => 36],
        ];

        $symptomMap = [];
        foreach ($symptoms as $symptomData) {
            $symptom = Symptom::query()->updateOrCreate(
                ['code' => $symptomData['code']],
                $symptomData
            );
            $symptomMap[$symptom->code] = $symptom->id;
        }

        $diseases = [
            [
                'code' => 'P1',
                'name' => 'Belalang',
                'sort_order' => 1,
                'description' => 'Gangguan pada pertanaman jagung yang dalam basis aturan artikel dipetakan dari gejala kekerdilan, kegagalan berbuah, tongkol tidak normal, dan klorosis daun.',
                'solution' => 'Lakukan pengamatan rutin pertanaman, bersihkan gulma di sekitar lahan, gunakan musuh alami atau insektisida anjuran bila populasi melampaui ambang kendali, serta pastikan nutrisi tanaman tercukupi.',
                'symptoms' => ['G1', 'G2', 'G3', 'G4'],
            ],
            [
                'code' => 'P2',
                'name' => 'Bercak Daun',
                'sort_order' => 2,
                'description' => 'Penyakit daun jagung yang menyebabkan jaringan daun mengalami perubahan warna kecoklatan hingga tanaman tampak layu akibat gangguan fotosintesis.',
                'solution' => 'Gunakan varietas tahan, lakukan rotasi tanaman, pangkas atau musnahkan daun terinfeksi berat, dan aplikasikan fungisida berbahan aktif mankozeb atau azoksistrobin sesuai dosis anjuran.',
                'symptoms' => ['G5', 'G6'],
            ],
            [
                'code' => 'P3',
                'name' => 'Bulai',
                'sort_order' => 3,
                'description' => 'Penyakit utama tanaman jagung yang dapat menurunkan produksi secara drastis pada fase vegetatif hingga generatif.',
                'solution' => 'Cabut dan musnahkan tanaman terinfeksi segera (eradikasi), lakukan perlakuan benih (seed treatment) menggunakan fungisida sistemik seperti dimetomorf atau metalaksil sebelum tanam, serta atur jadwal tanam serempak.',
                'symptoms' => ['G7', 'G8'],
            ],
            [
                'code' => 'P4',
                'name' => 'Busuk Batang',
                'sort_order' => 4,
                'description' => 'Gangguan penyakit pada jaringan tanaman jagung yang memengaruhi integritas organ tanaman dan kualitas hasil panen.',
                'solution' => 'Perbaiki drainase lahan agar tidak tergenang, hindari pemupukan nitrogen berlebih yang tidak diimbangi kalium, lakukan sanitasi sisa tanaman sakit, dan terapkan rotasi tanaman bukan sefamili.',
                'symptoms' => ['G9', 'G10', 'G11'],
            ],
            [
                'code' => 'P5',
                'name' => 'Gosong',
                'sort_order' => 5,
                'description' => 'Penyakit jamur pada tanaman jagung yang ditandai jaringan terinfeksi mengering/membusuk dan dapat melemahkan struktur tanaman.',
                'solution' => 'Musnahkan bagian tanaman yang terinfeksi sebelum spora menyebar, hindari luka mekanis pada tanaman saat pemeliharaan, dan gunakan benih sehat dari varietas toleran.',
                'symptoms' => ['G12', 'G13', 'G14', 'G15'],
            ],
            [
                'code' => 'P6',
                'name' => 'Hawar Daun',
                'sort_order' => 6,
                'description' => 'Penyakit oleh cendawan Helminthosporium turcicum / Exserohilum turcicum dengan gejala khas bercak oval hingga memanjang berbentuk elips abu-abu kecoklatan seperti terbakar.',
                'solution' => 'Tanam varietas jagung tahan hawar daun, jaga jarak tanam untuk sirkulasi udara yang baik, bersihkan sisa tanaman pascapanen, dan semprot fungisida kontak/sistemik bila gejala meluas.',
                'symptoms' => ['G16', 'G17', 'G18', 'G19'],
            ],
            [
                'code' => 'P7',
                'name' => 'Karat',
                'sort_order' => 7,
                'description' => 'Penyakit pada daun jagung yang mengganggu fungsi klorofil daun dan berpotensi menurunkan pengisian biji.',
                'solution' => 'Gunakan varietas toleran, kendalikan gulma inang, jaga keseimbangan pemupukan N-P-K, dan lakukan aplikasi fungisida bila intensitas serangan meningkat di musim lembap.',
                'symptoms' => ['G20', 'G21'],
            ],
            [
                'code' => 'P8',
                'name' => 'Lalat Bibit',
                'sort_order' => 8,
                'description' => 'Hama fase awal pertumbuhan jagung (Atherigona sp.) yang menyerang pucuk dan titik tumbuh bibit hingga daun menguning, layu, dan batang membusuk.',
                'solution' => 'Lakukan penanaman serempak di awal musim hujan, gunakan perlakuan benih insektisida sistemik sesuai anjuran, cabut bibit terserang parah, dan jaga kebersihan gulma.',
                'symptoms' => ['G22', 'G23', 'G24', 'G25'],
            ],
            [
                'code' => 'P9',
                'name' => 'Mosaik',
                'sort_order' => 9,
                'description' => 'Gangguan pada pertanaman jagung yang menyebabkan kerentanan pertumbuhan batang dan kerusakan struktur daun.',
                'solution' => 'Kendalikan vektor serangga penular, cabut tanaman bergejala berat untuk mencegah penularan, gunakan benih sehat bersertifikat, dan lakukan sanitasi lahan.',
                'symptoms' => ['G26', 'G27', 'G28'],
            ],
            [
                'code' => 'P10',
                'name' => 'Penggerek Batang',
                'sort_order' => 10,
                'description' => 'Hama penggerek (Ostrinia furnacalis) yang merusak jaringan daun dan batang sehingga mengganggu transportasi air dan hara.',
                'solution' => 'Lepaskan parasitoid telur Trichogramma sp., pangkas dan musnahkan bagian tanaman terserang, serta aplikasikan insektisida butiran pada pucuk atau penyemprotan tepat sasaran bila ambang kendali terlewati.',
                'symptoms' => ['G29'],
            ],
            [
                'code' => 'P11',
                'name' => 'Penggerek Tongkol',
                'sort_order' => 11,
                'description' => 'Hama larva pemakan jaringan daun/tongkol yang menyebabkan kerusakan daun hingga transparan atau berlubang.',
                'solution' => 'Pasang perangkap feromon, manfaatkan musuh alami seperti kepik predator, lakukan sanitasi lahan, dan aplikasikan biopestisida (Bacillus thuringiensis) atau insektisida anjuran pada fase larva muda.',
                'symptoms' => ['G30', 'G31'],
            ],
            [
                'code' => 'P12',
                'name' => 'Ulat Grayak',
                'sort_order' => 12,
                'description' => 'Hama ulat (Spodoptera frugiperda / S. litura) yang menyerang tanaman secara rakus hingga menyebabkan lubang pada bagian tanaman dan batang mudah patah.',
                'solution' => 'Lakukan pemantauan rutin pada pucuk daun, kumpulkan dan musnahkan kelompok telur/larva secara mekanis, semprotkan agen hayati Bt atau insektisida selektif pada sore hari langsung ke pucuk.',
                'symptoms' => ['G32', 'G33'],
            ],
            [
                'code' => 'P13',
                'name' => 'Ulat Tanah',
                'sort_order' => 13,
                'description' => 'Hama ulat perusak bagian tongkol dan pangkal tanaman jagung yang meninggalkan bekas kerusakan serta kotoran pada tongkol.',
                'solution' => 'Lakukan pengolahan tanah sempurna sebelum tanam untuk mematikan pupa, jaga sanitasi gulma, lakukan pengumpulan ulat pada pagi/sore hari, dan gunakan insektisida tabur/semprot sesuai ambang pengendalian.',
                'symptoms' => ['G34', 'G35', 'G36'],
            ],
        ];

        foreach ($diseases as $diseaseData) {
            $symptomCodes = $diseaseData['symptoms'];
            unset($diseaseData['symptoms']);

            $disease = Disease::query()->updateOrCreate(
                ['code' => $diseaseData['code']],
                $diseaseData
            );

            $syncPayload = [];
            foreach ($symptomCodes as $index => $code) {
                $syncPayload[$symptomMap[$code]] = ['sort_order' => $index + 1];
            }

            $disease->symptoms()->sync($syncPayload);
        }
    }
}

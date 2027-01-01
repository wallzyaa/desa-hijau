<?php

namespace Tests\Feature;

use App\Filament\Resources\Plants\Pages\EditPlant;
use App\Models\Plant;
use App\Models\User;
use App\Support\PlantImporter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PlantProfileTest extends TestCase
{
    use RefreshDatabase;

    private function buat(array $override = []): Plant
    {
        return Plant::create(array_merge([
            'nama_tanaman' => 'Terong Ungu',
            'nama_ilmiah' => 'Solanum melongena L.',
            'kategori' => 'Sayuran',
            'famili' => 'Solanaceae',
        ], $override));
    }

    private function csv(array $baris, string $header): string
    {
        $path = tempnam(sys_get_temp_dir(), 'profil').'.csv';
        file_put_contents($path, "\xEF\xBB\xBF".$header."\n".implode("\n", $baris)."\n");

        return $path;
    }

    public function test_importer_membaca_kolom_baru_dan_mempertahankan_baris_baru(): void
    {
        $header = 'nama_tanaman,nama_ilmiah,nama_lokal,nama_lain,sinonim,kategori,famili,kerajaan,divisi,kelas,ordo,deskripsi,manfaat,syarat_tumbuh,masa_panen,hama_penyakit,catatan_hama_penyakit,tips_budidaya,catatan,status';

        $path = $this->csv([
            '"Terong Ungu","Solanum melongena L.","terong ungu, terung","eggplant, brinjal","","Sayuran","Solanaceae","Plantae","Tracheophyta","Magnoliopsida","Solanales","Tentang tanaman: terong.","Buah muda dimanfaatkan sebagai sayur.","- Suhu optimal 22-30 °C.'."\n".'- Butuh sinar matahari penuh.","- Panen mulai 50-60 HST.'."\n".'- Panen diulang tiap 3-7 hari.","Kutu daun (Aphididae) | Daun mengerut | Konservasi predator'."\n".'Layu bakteri | Tanaman layu | Bibit sehat","Pestisida pilihan terakhir.","Tanam pagi atau sore.'."\n".'Jangan menanam di bekas tomat.","Catatan kecil.","Belum ditanam"',
        ], $header);

        $hasil = (new PlantImporter())->import($path);
        @unlink($path);

        $this->assertSame(1, $hasil['ditambah']);
        $this->assertCount(0, $hasil['tidak_valid']);

        $p = Plant::where('slug', 'terong-ungu')->firstOrFail();

        $this->assertSame('terong ungu, terung', $p->nama_lokal);
        $this->assertSame('eggplant, brinjal', $p->nama_lain);
        $this->assertSame('Plantae', $p->kerajaan);
        $this->assertSame('Tracheophyta', $p->divisi);
        $this->assertSame('Magnoliopsida', $p->kelas);
        $this->assertSame('Solanales', $p->ordo);
        $this->assertSame("- Suhu optimal 22-30 °C.\n- Butuh sinar matahari penuh.", $p->syarat_tumbuh);
        $this->assertStringContainsString("\n", $p->masa_panen);
        $this->assertStringContainsString("\n", $p->hama_penyakit);
        $this->assertStringContainsString("\n", $p->tips_budidaya);
        $this->assertSame('Pestisida pilihan terakhir.', $p->catatan_hama_penyakit);
        $this->assertSame('Catatan kecil.', $p->catatan);
    }

    public function test_importer_update_memperbarui_tanpa_menggandakan(): void
    {
        $awal = $this->buat(['deskripsi' => 'Lama', 'nama_lokal' => null]);

        $header = 'nama_tanaman,kategori,deskripsi,nama_lokal,kerajaan,catatan';
        $path = $this->csv(['"Terong Ungu","Sayuran","Deskripsi baru","terong ungu, terung","plantae","Catatan baru"'], $header);

        // Tanpa --update: dilewati.
        $this->artisan('plants:import', ['path' => $path])
            ->expectsOutputToContain('0 ditambahkan')
            ->expectsOutputToContain('1 dilewati')
            ->assertSuccessful();

        $this->assertSame('Lama', $awal->fresh()->deskripsi);

        // Dengan --update: diperbarui, tidak menggandakan.
        $this->artisan('plants:import', ['path' => $path, '--update' => true])
            ->expectsOutputToContain('1 diperbarui')
            ->assertSuccessful();

        $this->assertDatabaseCount('plants', 1);

        $baru = $awal->fresh();
        $this->assertSame('Deskripsi baru', $baru->deskripsi);
        $this->assertSame('terong ungu, terung', $baru->nama_lokal);
        $this->assertSame('Plantae', $baru->kerajaan);
        $this->assertSame('Catatan baru', $baru->catatan);
        $this->assertSame('terong-ungu', $baru->slug);

        @unlink($path);
    }

    public function test_update_tidak_menimpa_foto_yang_sudah_ada_dengan_nilai_kosong(): void
    {
        $p = $this->buat(['foto_url' => 'plants/lama.jpg']);

        $path = $this->csv(['"Terong Ungu","Sayuran","Deskripsi baru","","",""'], 'nama_tanaman,kategori,deskripsi,foto_url,link_bibit,catatan');

        (new PlantImporter())->import($path, true);
        @unlink($path);

        $this->assertSame('plants/lama.jpg', $p->fresh()->foto_url);
        $this->assertSame('Deskripsi baru', $p->fresh()->deskripsi);
    }

    public function test_slug_tidak_berubah_saat_nama_diedit_setelah_dibuat(): void
    {
        $p = $this->buat();

        $p->update(['nama_tanaman' => 'Terong Ungu Baru']);

        $this->assertSame('terong-ungu', $p->fresh()->slug);
    }

    public function test_kerajaan_divisi_kelas_ordo_dinormalisasi(): void
    {
        $p = $this->buat([
            'kerajaan' => '  plantae ',
            'divisi' => 'TRACHEOPHYTA',
            'kelas' => 'magnoliopsida',
            'ordo' => '  solanales  ',
        ]);

        $this->assertSame('Plantae', $p->kerajaan);
        $this->assertSame('Tracheophyta', $p->divisi);
        $this->assertSame('Magnoliopsida', $p->kelas);
        $this->assertSame('Solanales', $p->ordo);
    }

    public function test_blok_info_baru_tampil_dan_terurut(): void
    {
        $p = $this->buat([
            'deskripsi' => "Paragraf deskripsi.\n- Butir deskripsi.",
            'catatan' => 'Catatan kecil deskripsi.',
            'manfaat' => 'Manfaat tanaman.',
            'syarat_tumbuh' => "- Suhu optimal 22-30 °C.\n- Butuh matahari penuh.",
            'masa_panen' => "- Panen mulai 50-60 HST.",
            'cara_tanam' => 'Cara tanam lama.',
            'perawatan' => 'Siram di pangkal batang.',
            'ciri_ciri' => 'Daun lebar dan berbulu.',
            'hama_penyakit' => 'Kutu daun | Daun mengerut | Konservasi predator',
            'catatan_hama_penyakit' => 'Pestisida pilihan terakhir.',
            'tips_budidaya' => "Tanam pagi atau sore.\nPetik saat masih mengilap.",
        ]);

        $this->get('/tanaman/'.$p->slug)
            ->assertOk()
            ->assertSeeInOrder([
                'Tentang', 'Budidaya', 'Hama &amp; Penyakit',
                'Manfaat', 'Manfaat tanaman.',
                'Syarat tumbuh', 'Suhu optimal 22-30 °C.',
                'Perawatan',
                'Masa panen', 'Panen mulai 50-60 HST.',
                'Tips budidaya', 'Tanam pagi atau sore.', 'Petik saat masih mengilap.',
                'Hama dan penyakit', 'Kutu daun', 'Konservasi predator', 'Pestisida pilihan terakhir.',
            ], false)
            ->assertDontSee('>Deskripsi<', false);
    }

    public function test_blok_info_baru_tersembunyi_saat_kosong(): void
    {
        $p = $this->buat(['deskripsi' => 'Hanya deskripsi.', 'famili' => null, 'nama_ilmiah' => null]);

        $this->get('/tanaman/'.$p->slug)
            ->assertOk()
            ->assertSee('Hanya deskripsi.')
            ->assertDontSee('data-plant-tabs', false)
            ->assertDontSee('Syarat tumbuh')
            ->assertDontSee('Masa panen')
            ->assertDontSee('Hama dan penyakit')
            ->assertDontSee('Tips budidaya')
            ->assertDontSee('Catatan kecil');
    }

    public function test_rich_text_membuat_butir_dan_paragraf_serta_escape_script(): void
    {
        $p = $this->buat([
            'syarat_tumbuh' => "- Butir satu\n- Butir dua\nParagraf biasa <script>alert('x')</script>",
        ]);

        $this->get('/tanaman/'.$p->slug)
            ->assertOk()
            ->assertSee('list-disc', false)
            ->assertSee('<li>Butir satu</li>', false)
            ->assertSee('<li>Butir dua</li>', false)
            ->assertSee('Paragraf biasa &lt;script&gt;', false)
            ->assertDontSee('<script>alert', false);
    }

    public function test_tabel_hama_tiga_kolom_di_desktop_dan_kartu_di_hp_serta_baris_tidak_valid_jadi_paragraf(): void
    {
        $p = $this->buat([
            'hama_penyakit' => "Kutu daun | Daun mengerut | Konservasi predator\nBaris tanpa kolom lengkap",
        ]);

        $this->get('/tanaman/'.$p->slug)
            ->assertOk()
            ->assertSee('Hama atau penyakit')
            ->assertSee('Gejala')
            ->assertSee('Pengendalian')
            ->assertSee('hidden overflow-x-auto md:block', false)
            ->assertSee('divide-y divide-line md:hidden', false)
            ->assertSee('Kutu daun')
            ->assertSee('Daun mengerut')
            ->assertSee('Konservasi predator')
            ->assertSee('Baris tanpa kolom lengkap');
    }

    public function test_catatan_hst_muncul_hanya_bila_ada_hst(): void
    {
        $dengan = $this->buat(['nama_tanaman' => 'Terong HST', 'masa_panen' => '- Panen 50-60 HST.']);
        $tanpa = $this->buat(['nama_tanaman' => 'Jahe Bulan', 'masa_panen' => '- Panen 8-10 bulan.']);

        $this->get('/tanaman/'.$dengan->slug)
            ->assertOk()
            ->assertSee('HST = hari setelah tanam (pindah tanam), bukan setelah semai.');

        $this->get('/tanaman/'.$tanpa->slug)
            ->assertOk()
            ->assertDontSee('HST = hari setelah tanam');

        // Juga terpicu dari estimasi_panen.
        $dariEstimasi = $this->buat(['nama_tanaman' => 'Seledri HST', 'estimasi_panen' => '40-150 HST']);

        $this->get('/tanaman/'.$dariEstimasi->slug)
            ->assertOk()
            ->assertSee('HST = hari setelah tanam');
    }

    public function test_catatan_dosis_per_hektare_muncul_hanya_bila_relevan(): void
    {
        $dengan = $this->buat(['nama_tanaman' => 'Tomat Lahan', 'perawatan' => 'Pupuk dasar per hektare: pupuk kandang 20 ton dan NPK 500 kg.']);
        $tanpa = $this->buat(['nama_tanaman' => 'Kumis Kucing', 'perawatan' => 'Siram teratur.']);

        $this->get('/tanaman/'.$dengan->slug)
            ->assertOk()
            ->assertSee('Dosis per hektare berlaku untuk lahan. Untuk pot, ikuti takaran pada label pupuk.');

        $this->get('/tanaman/'.$tanpa->slug)
            ->assertOk()
            ->assertDontSee('Dosis per hektare berlaku untuk lahan');

        $tonHa = $this->buat(['nama_tanaman' => 'Cabai Lahan', 'perawatan' => 'Kebutuhan pupuk 10 ton/ha.']);

        $this->get('/tanaman/'.$tonHa->slug)
            ->assertOk()
            ->assertSee('Dosis per hektare berlaku untuk lahan');
    }

    public function test_details_identitas_dan_klasifikasi_lengkap(): void
    {
        $p = $this->buat([
            'kerajaan' => 'Plantae',
            'divisi' => 'Tracheophyta',
            'kelas' => 'Magnoliopsida',
            'ordo' => 'Solanales',
            'nama_lokal' => 'terong ungu, terung',
            'nama_lain' => 'eggplant, brinjal',
            'sinonim' => 'Solanum esculentum',
        ]);

        $this->get('/tanaman/'.$p->slug)
            ->assertOk()
            ->assertSee('<details', false)
            ->assertSee('Identitas dan klasifikasi lengkap')
            ->assertSee('Plantae › Tracheophyta › Magnoliopsida › Solanales › Solanaceae › Solanum › Solanum melongena L.')
            ->assertSee('Nama lokal')
            ->assertSee('terong ungu, terung')
            ->assertSee('Nama lain')
            ->assertSee('eggplant, brinjal')
            ->assertSee('Sinonim')
            ->assertSee('italic', false);
    }

    public function test_details_tersembunyi_kalau_tidak_ada_data_identitas_maupun_klasifikasi(): void
    {
        $p = $this->buat(['famili' => null]);

        $this->get('/tanaman/'.$p->slug)
            ->assertOk()
            ->assertDontSee('Identitas dan klasifikasi lengkap')
            ->assertDontSee('<details', false);
    }

    public function test_form_admin_menyimpan_kolom_profil_baru(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $p = $this->buat();
        $this->actingAs($admin);

        Livewire::test(EditPlant::class, ['record' => $p->getRouteKey()])
            ->fillForm([
                'nama_lokal' => 'terong ungu, terung',
                'nama_lain' => 'eggplant',
                'sinonim' => 'Solanum esculentum',
                'kerajaan' => 'plantae',
                'divisi' => 'Tracheophyta',
                'kelas' => 'Magnoliopsida',
                'ordo' => 'solanales',
                'syarat_tumbuh' => "- Suhu optimal 22-30 °C.\n- Butuh sinar matahari.",
                'masa_panen' => "- Panen 50-60 HST.",
                'hama_penyakit' => 'Kutu daun | Daun mengerut | Konservasi predator',
                'catatan_hama_penyakit' => 'Pestisida pilihan terakhir.',
                'tips_budidaya' => "Tanam pagi.\nPasang ajir.",
                'catatan' => 'Catatan kecil.',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $baru = $p->fresh();

        $this->assertSame('terong ungu, terung', $baru->nama_lokal);
        $this->assertSame('eggplant', $baru->nama_lain);
        $this->assertSame('Solanum esculentum', $baru->sinonim);
        $this->assertSame('Plantae', $baru->kerajaan);
        $this->assertSame('Tracheophyta', $baru->divisi);
        $this->assertSame('Magnoliopsida', $baru->kelas);
        $this->assertSame('Solanales', $baru->ordo);
        $this->assertStringContainsString('Suhu optimal', (string) $baru->syarat_tumbuh);
        $this->assertStringContainsString('50-60 HST', (string) $baru->masa_panen);
        $this->assertStringContainsString('Kutu daun', (string) $baru->hama_penyakit);
        $this->assertSame('Pestisida pilihan terakhir.', $baru->catatan_hama_penyakit);
        $this->assertStringContainsString('Pasang ajir', (string) $baru->tips_budidaya);
        $this->assertSame('Catatan kecil.', $baru->catatan);
        $this->assertSame('terong-ungu', $baru->slug);
    }
}

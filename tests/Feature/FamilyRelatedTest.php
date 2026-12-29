<?php

namespace Tests\Feature;

use App\Models\Plant;
use App\Support\PlantImporter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class FamilyRelatedTest extends TestCase
{
    use RefreshDatabase;

    private function buat(string $nama, array $override = []): Plant
    {
        return Plant::create(array_merge([
            'nama_tanaman' => $nama,
            'nama_ilmiah' => 'Solanum lycopersicum L.',
            'kategori' => 'Sayuran',
            'status' => Plant::STATUS_BELUM,
        ], $override));
    }

    public function test_related_plants_memakai_famili_sama_tanpa_peduli_huruf_besar_kecil_dan_spasi(): void
    {
        $utama = $this->buat('Tomat', ['famili' => 'Solanaceae']);
        $spasi = $this->buat('Terong Ungu', ['famili' => 'Amaranthaceae']);
        // Paksa nilai mentah di database dengan spasi & huruf kecil untuk menguji perbandingan.
        DB::table('plants')->where('id', $spasi->id)->update(['famili' => '  solanaceae ']);
        $kapital = $this->buat('Cabai Merah', ['famili' => 'SOLANACEAE']);
        $lain = $this->buat('Bayam Hijau', ['famili' => 'Amaranthaceae']);

        $hasil = $utama->relatedPlants();

        $this->assertSame('sekeluarga', $hasil['mode']);
        $this->assertSame(['Cabai Merah', 'Terong Ungu'], $hasil['plants']->pluck('nama_tanaman')->sort()->values()->all());
        $this->assertNotContains($utama->id, $hasil['plants']->pluck('id')->all());
        $this->assertNotContains($lain->id, $hasil['plants']->pluck('id')->all());
    }

    public function test_related_plants_maksimal_empat(): void
    {
        $utama = $this->buat('Jahe', ['famili' => 'Zingiberaceae', 'kategori' => 'Tanaman Obat']);

        foreach (['Kencur', 'Kunyit', 'Lengkuas', 'Temulawak', 'Kunci', 'Kapulaga'] as $nama) {
            $this->buat($nama, ['famili' => 'Zingiberaceae', 'kategori' => 'Tanaman Obat']);
        }

        $hasil = $utama->relatedPlants();

        $this->assertSame('sekeluarga', $hasil['mode']);
        $this->assertCount(4, $hasil['plants']);
    }

    public function test_related_plants_urutan_sudah_ditanam_dulu_lalu_terbaru(): void
    {
        $utama = $this->buat('Jahe', ['famili' => 'Zingiberaceae', 'kategori' => 'Tanaman Obat']);
        $kunyit = $this->buat('Kunyit', ['famili' => 'Zingiberaceae', 'kategori' => 'Tanaman Obat']);
        $lengkuas = $this->buat('Lengkuas', ['famili' => 'Zingiberaceae', 'kategori' => 'Tanaman Obat', 'status' => Plant::STATUS_SUDAH]);
        $kencur = $this->buat('Kencur', ['famili' => 'Zingiberaceae', 'kategori' => 'Tanaman Obat']);

        DB::table('plants')->where('id', $kunyit->id)->update(['created_at' => now()->subDays(2)]);
        DB::table('plants')->where('id', $lengkuas->id)->update(['created_at' => now()->subDays(5)]);
        DB::table('plants')->where('id', $kencur->id)->update(['created_at' => now()]);

        $hasil = $utama->relatedPlants();

        $this->assertSame(['Lengkuas', 'Kencur', 'Kunyit'], $hasil['plants']->pluck('nama_tanaman')->all());
    }

    public function test_fallback_ke_kategori_saat_famili_kosong(): void
    {
        $utama = $this->buat('Kangkung', ['kategori' => 'Sayuran', 'famili' => null]);
        $sayuran = $this->buat('Bayam Hijau', ['kategori' => 'Sayuran', 'famili' => 'Amaranthaceae']);
        $this->buat('Mawar', ['kategori' => 'Bunga', 'famili' => 'Rosaceae']);

        $hasil = $utama->relatedPlants();

        $this->assertSame('sekategori', $hasil['mode']);
        $this->assertSame(['Bayam Hijau'], $hasil['plants']->pluck('nama_tanaman')->all());
        $this->assertContains($sayuran->id, $hasil['plants']->pluck('id')->all());
    }

    public function test_fallback_ke_kategori_saat_tidak_ada_kerabat_di_famili_yang_sama(): void
    {
        $utama = $this->buat('Kangkung', ['kategori' => 'Sayuran', 'famili' => 'Convolvulaceae']);
        $this->buat('Bayam Hijau', ['kategori' => 'Sayuran', 'famili' => 'Amaranthaceae']);
        $this->buat('Mawar', ['kategori' => 'Bunga', 'famili' => 'Rosaceae']);

        $hasil = $utama->relatedPlants();

        $this->assertSame('sekategori', $hasil['mode']);
        $this->assertSame(['Bayam Hijau'], $hasil['plants']->pluck('nama_tanaman')->all());
    }

    public function test_related_plants_kosong_kalau_tidak_ada_tanaman_lain(): void
    {
        $utama = $this->buat('Sambiloto', ['kategori' => 'Tanaman Obat', 'famili' => 'Acanthaceae']);

        $hasil = $utama->relatedPlants();

        $this->assertNull($hasil['mode']);
        $this->assertCount(0, $hasil['plants']);
    }

    public function test_famili_dinormalisasi_saat_disimpan(): void
    {
        $this->assertSame('Solanaceae', $this->buat('Tomat', ['famili' => '  solanaceae  '])->famili);
        $this->assertSame('Solanaceae', $this->buat('Terong', ['famili' => 'SOLANACEAE'])->famili);
        $this->assertSame('Amaranthaceae', $this->buat('Bayam', ['famili' => "Amaranthaceae\t"])->famili);
        $this->assertNull($this->buat('Kangkung', ['famili' => '   '])->famili);
        $this->assertNull($this->buat('Mawar', ['famili' => null])->famili);
    }

    public function test_importer_membaca_kolom_famili_dan_aliasnya(): void
    {
        $csv = "\xEF\xBB\xBFnama_tanaman,nama_ilmiah,kategori,famili,deskripsi\n"
            ."Tomat,Solanum lycopersicum L.,Sayuran,solanaceae,Deskripsi tomat.\n"
            ."Terong Ungu,Solanum melongena L.,Sayuran,  SOLANACEAE ,Deskripsi terong.\n"
            ."Bayam Hijau,Amaranthus tricolor L.,Sayuran,,Deskripsi bayam.\n";

        $path = tempnam(sys_get_temp_dir(), 'famili-');
        file_put_contents($path, $csv);

        $hasil = (new PlantImporter())->import($path);
        unlink($path);

        $this->assertSame(3, $hasil['ditambah']);
        $this->assertSame('Solanaceae', Plant::where('nama_tanaman', 'Tomat')->first()->famili);
        $this->assertSame('Solanaceae', Plant::where('nama_tanaman', 'Terong Ungu')->first()->famili);
        $this->assertNull(Plant::where('nama_tanaman', 'Bayam Hijau')->first()->famili);

        // Alias "family".
        $pathAlias1 = tempnam(sys_get_temp_dir(), 'famili-');
        file_put_contents($pathAlias1, "nama_tanaman,kategori,family\nKunyit,Tanaman Obat,ZINGIBERACEAE\n");
        (new PlantImporter())->import($pathAlias1);
        unlink($pathAlias1);

        // Alias "famili_botani".
        $pathAlias2 = tempnam(sys_get_temp_dir(), 'famili-');
        file_put_contents($pathAlias2, "nama_tanaman,kategori,famili_botani\nJahe,Tanaman Obat,zingiberaceae\n");
        (new PlantImporter())->import($pathAlias2);
        unlink($pathAlias2);

        $this->assertSame('Zingiberaceae', Plant::where('nama_tanaman', 'Kunyit')->first()->famili);
        $this->assertSame('Zingiberaceae', Plant::where('nama_tanaman', 'Jahe')->first()->famili);
    }

    public function test_judul_dan_label_bagian_terkait_mengikuti_mode(): void
    {
        $utama = $this->buat('Tomat', ['famili' => 'Solanaceae']);
        $this->buat('Terong Ungu', ['famili' => 'Solanaceae']);
        $this->buat('Cabai Merah', ['famili' => 'Solanaceae']);
        $this->buat('Bayam Hijau', ['famili' => 'Amaranthaceae']);

        $this->get('/tanaman/'.$utama->slug)
            ->assertOk()
            ->assertSee('Tanaman sekeluarga')
            ->assertSee('Famili Solanaceae — kerabat Cabai Merah &amp; Terong Ungu', false)
            ->assertSee('Famili = kelompok tanaman yang berkerabat dekat')
            ->assertDontSee('>Tanaman lain<', false);

        // Tanaman tanpa kerabat: mode "Tanaman lain" tanpa label famili.
        $sendiri = $this->buat('Kangkung', ['kategori' => 'Sayuran', 'famili' => 'Convolvulaceae']);

        $this->get('/tanaman/'.$sendiri->slug)
            ->assertOk()
            ->assertSee('Tanaman lain')
            ->assertDontSee('Tanaman sekeluarga')
            ->assertDontSee('kerabat')
            ->assertDontSee('Famili = kelompok tanaman yang berkerabat dekat');
    }

    public function test_bagian_terkait_disembunyikan_kalau_tidak_ada_tanaman_lain(): void
    {
        $utama = $this->buat('Sambiloto', ['kategori' => 'Tanaman Obat', 'famili' => 'Acanthaceae']);

        $this->get('/tanaman/'.$utama->slug)
            ->assertOk()
            ->assertDontSee('Tanaman sekeluarga')
            ->assertDontSee('Tanaman lain');
    }

    public function test_klasifikasi_ilmiah_menampilkan_famili_genus_dan_spesies(): void
    {
        $jahe = $this->buat('Jahe', [
            'kategori' => 'Tanaman Obat',
            'famili' => 'Zingiberaceae',
            'nama_ilmiah' => 'Zingiber officinale Roscoe',
        ]);

        $this->assertSame('Zingiber', $jahe->genus);
        $this->assertSame('Capsicum', $this->buat('Cabai', ['nama_ilmiah' => 'capsicum annuum L.'])->genus);

        $this->get('/tanaman/'.$jahe->slug)
            ->assertOk()
            ->assertSee('Klasifikasi ilmiah')
            ->assertSee('Famili')
            ->assertSee('Zingiberaceae')
            ->assertSee('Genus')
            ->assertSee('Zingiber')
            ->assertSee('Spesies')
            ->assertSee('Zingiber officinale Roscoe')
            ->assertSee('italic', false);
    }

    public function test_klasifikasi_ilmiah_tersembunyi_saat_famili_kosong(): void
    {
        $tanpaFamili = $this->buat('Kangkung', ['famili' => null]);

        $this->get('/tanaman/'.$tanpaFamili->slug)
            ->assertOk()
            ->assertDontSee('Klasifikasi ilmiah')
            ->assertDontSee('Genus');
    }

    public function test_klasifikasi_hanya_menampilkan_baris_yang_datanya_terisi(): void
    {
        $tanpaNamaIlmiah = $this->buat('Bayam Hijau', ['famili' => 'Amaranthaceae', 'nama_ilmiah' => null]);

        $this->get('/tanaman/'.$tanpaNamaIlmiah->slug)
            ->assertOk()
            ->assertSee('Klasifikasi ilmiah')
            ->assertSee('Amaranthaceae')
            ->assertDontSee('Genus')
            ->assertDontSee('Spesies');
    }
}

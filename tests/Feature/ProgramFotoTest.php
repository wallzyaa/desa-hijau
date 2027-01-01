<?php

namespace Tests\Feature;

use App\Filament\Resources\ProgramFotos\Pages\EditProgramFoto;
use App\Models\ProgramFoto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ProgramFotoTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    public function test_kartu_program_memakai_ikon_kalau_foto_belum_ada(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Penanaman tanaman')
            ->assertSee('rounded-full bg-green-100 text-green-800', false)
            ->assertDontSee('aspect-[4/3] w-full overflow-hidden bg-green-100', false);
    }

    public function test_kartu_program_menampilkan_foto_kalau_tersedia(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('program/penanaman.jpg', 'x');
        ProgramFoto::create(['kunci' => 'penanaman', 'foto' => 'program/penanaman.jpg']);

        $this->get('/')
            ->assertOk()
            ->assertSee(Storage::disk('public')->url('program/penanaman.jpg'), false)
            ->assertSee('aspect-[4/3] w-full overflow-hidden bg-green-100', false)
            ->assertSee('alt="Foto Penanaman tanaman"', false)
            // Kegiatan lain yang belum punya foto tetap memakai ikon.
            ->assertSee('Biopori')
            ->assertSee('rounded-full bg-green-100 text-green-800', false);
    }

    public function test_tautan_lihat_katalog_dihapus_dari_kartu_program(): void
    {
        // Tersisa satu saja: tombol di hero.
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, 'Lihat katalog tanaman'));
    }

    public function test_halaman_admin_foto_program_hanya_untuk_admin_dan_membuat_baris_kegiatan(): void
    {
        $this->get('/admin/program-fotos')->assertRedirect('/admin/login');

        $bukanAdmin = User::factory()->create(['is_admin' => false]);
        $this->actingAs($bukanAdmin)->get('/admin/program-fotos')->assertForbidden();

        $this->actingAs($this->admin())
            ->get('/admin/program-fotos')
            ->assertOk()
            ->assertSee('Program Kerja');

        $this->assertSame(['biopori', 'pemilahan', 'penanaman'], ProgramFoto::orderBy('kunci')->pluck('kunci')->all());
    }

    public function test_admin_mengunggah_foto_program_diperkecil_dan_tampil_di_beranda(): void
    {
        Storage::fake('public');
        ProgramFoto::pastikanBaris();
        $foto = ProgramFoto::where('kunci', 'biopori')->firstOrFail();

        $this->actingAs($this->admin());

        Livewire::test(EditProgramFoto::class, ['record' => $foto->getRouteKey()])
            ->fillForm(['foto' => UploadedFile::fake()->image('biopori.jpg', 2400, 1600)])
            ->call('save')
            ->assertHasNoFormErrors();

        $foto->refresh();

        $this->assertStringStartsWith('program/', $foto->foto);
        $this->assertStringEndsWith('.jpg', $foto->foto);
        Storage::disk('public')->assertExists($foto->foto);

        $info = getimagesize(Storage::disk('public')->path($foto->foto));
        $this->assertSame(1920, $info[0]);
        $this->assertSame(1280, $info[1]);

        $this->get('/')
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($foto->foto), false);
    }

    public function test_mengosongkan_foto_program_membuat_kartu_kembali_memakai_ikon(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('program/biopori.jpg', 'x');
        $foto = ProgramFoto::create(['kunci' => 'biopori', 'foto' => 'program/biopori.jpg']);

        $this->actingAs($this->admin());

        Livewire::test(EditProgramFoto::class, ['record' => $foto->getRouteKey()])
            ->fillForm(['foto' => null])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertNull($foto->fresh()->foto);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('program/biopori.jpg', false);
    }

    public function test_admin_bisa_mengubah_judul_dan_deskripsi_kartu_program(): void
    {
        ProgramFoto::pastikanBaris();
        $foto = ProgramFoto::where('kunci', 'penanaman')->firstOrFail();

        $this->actingAs($this->admin());

        Livewire::test(EditProgramFoto::class, ['record' => $foto->getRouteKey()])
            ->fillForm([
                'judul' => 'Menanam bersama warga',
                'deskripsi' => 'Kegiatan menanam di pekarangan warga setiap Minggu pagi.',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $foto->refresh();

        $this->assertSame('Menanam bersama warga', $foto->judul);
        $this->assertSame('Kegiatan menanam di pekarangan warga setiap Minggu pagi.', $foto->deskripsi);

        $this->get('/')
            ->assertOk()
            ->assertSee('Menanam bersama warga')
            ->assertSee('Kegiatan menanam di pekarangan warga setiap Minggu pagi.')
            ->assertDontSee('Menanam sayuran, bunga, dan tanaman obat keluarga (TOGA) di lingkungan desa.')
            // Kegiatan lain yang teksnya tidak diubah tetap memakai config.
            ->assertSee('Biopori')
            ->assertSee('Lubang resapan di tanah yang diisi sampah organik, membantu air meresap dan sampah menjadi kompos.');
    }

    public function test_judul_dan_deskripsi_kosong_memakai_teks_config(): void
    {
        $foto = ProgramFoto::create([
            'kunci' => 'biopori',
            'judul' => 'Judul Lama',
            'deskripsi' => 'Deskripsi lama',
        ]);

        $this->assertSame('Judul Lama', $foto->judul_tampil);
        $this->assertSame('Deskripsi lama', $foto->deskripsi_tampil);

        $foto->update(['judul' => '   ', 'deskripsi' => null]);
        $foto->refresh();

        $this->assertSame('Biopori', $foto->judul_tampil);
        $this->assertSame(
            'Lubang resapan di tanah yang diisi sampah organik, membantu air meresap dan sampah menjadi kompos.',
            $foto->deskripsi_tampil,
        );

        $this->get('/')
            ->assertOk()
            ->assertSee('Biopori')
            ->assertDontSee('Judul Lama')
            ->assertDontSee('Deskripsi lama');
    }

    public function test_form_edit_foto_program_kerja_bersih_tanpa_placeholder_config(): void
    {
        ProgramFoto::pastikanBaris();
        $foto = ProgramFoto::where('kunci', 'penanaman')->firstOrFail();

        $this->actingAs($this->admin())
            ->get("/admin/program-fotos/{$foto->getRouteKey()}/edit")
            ->assertOk()
            ->assertSee('Ubah Program Kerja')
            ->assertSee('Kartu Program Kerja Desa Hijau')
            ->assertSee('Judul program kerja')
            ->assertSee('Deskripsi program kerja')
            ->assertDontSee('placeholder="Penanaman tanaman"', false)
            ->assertDontSee('placeholder="Menanam sayuran, bunga, dan tanaman obat keluarga (TOGA)', false)
            ->assertDontSee('config/desa_hijau.php');
    }

    public function test_judul_kartu_program_tampil_di_tabel_admin(): void
    {
        ProgramFoto::create(['kunci' => 'penanaman', 'judul' => 'Judul Kustom Penanaman']);

        $this->actingAs($this->admin())
            ->get('/admin/program-fotos')
            ->assertOk()
            ->assertSee('Judul kartu')
            ->assertSee('Judul Kustom Penanaman');
    }

    public function test_kartu_program_bisa_dibuka_dan_menampilkan_penjelasan_galeri_serta_penulis(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('program/galeri/foto-1.jpg', 'x');
        Storage::disk('public')->put('program/galeri/foto-2.jpg', 'x');

        ProgramFoto::create([
            'kunci' => 'biopori',
            'penjelasan' => 'Penjelasan lengkap pembuatan lubang biopori bersama warga.',
            'galeri' => ['program/galeri/foto-1.jpg', 'program/galeri/foto-2.jpg'],
            'penulis' => 'Divisi Lingkungan KKN',
        ]);

        // Kartu di beranda punya id="program" dan tautan ke halaman detail program.
        $this->get('/')
            ->assertOk()
            ->assertSee('id="program"', false)
            ->assertSee(route('program.show', 'biopori'), false);

        // Halaman detail menampilkan penjelasan lama, semua foto galeri, penulis "OLEH ...", dan tombol kembali ke #program.
        $this->get(route('program.show', 'biopori'))
            ->assertOk()
            ->assertSee('Biopori')
            ->assertSee('Penjelasan lengkap pembuatan lubang biopori bersama warga.')
            ->assertSee(Storage::disk('public')->url('program/galeri/foto-1.jpg'), false)
            ->assertSee(Storage::disk('public')->url('program/galeri/foto-2.jpg'), false)
            ->assertSee('OLEH')
            ->assertSee('Divisi Lingkungan KKN')
            ->assertDontSee('Tentang Biopori')
            ->assertDontSee('Penulis / Pelaksana')
            ->assertSee('href="'.route('home').'#program"', false);

        // Program yang tidak ada di config mengembalikan 404.
        $this->get('/program/tidak-ada')->assertNotFound();
    }

    public function test_admin_bisa_menyimpan_penjelasan_galeri_dan_penulis_program(): void
    {
        Storage::fake('public');
        ProgramFoto::pastikanBaris();
        $program = ProgramFoto::where('kunci', 'pemilahan')->firstOrFail();

        $this->actingAs($this->admin());

        Livewire::test(EditProgramFoto::class, ['record' => $program->getRouteKey()])
            ->fillForm([
                'tanggal_kegiatan' => '2027-01-15',
                'deskripsi' => 'Ringkasan singkat pemilahan sampah desa.',
                'konten' => [
                    'block-1' => [
                        'type' => 'paragraf',
                        'data' => [
                            'teks' => 'Sosialisasi pemilahan sampah organik dan anorganik.',
                        ],
                    ],
                    'block-2' => [
                        'type' => 'gambar',
                        'data' => [
                            'foto' => [UploadedFile::fake()->image('sisipan.jpg', 1200, 800)],
                            'keterangan' => 'Suasana sosialisasi bersama warga.',
                        ],
                    ],
                    'block-3' => [
                        'type' => 'paragraf',
                        'data' => [
                            'teks' => 'Paragraf kedua mengenai tindak lanjut kegiatan.',
                        ],
                    ],
                ],
                'galeri' => [
                    'item-1' => [
                        'foto' => [UploadedFile::fake()->image('kegiatan.jpg', 1200, 800)],
                        'judul' => 'Edukasi Pilah Sampah',
                        'keterangan' => 'Warga mengikuti sosialisasi pemilahan sampah di balai desa.',
                    ],
                ],
                'penulis' => 'Tim KKN Sukajaya',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $program->refresh();

        $this->assertSame('2027-01-15', $program->tanggal_kegiatan?->toDateString());
        $this->assertSame('Tim KKN Sukajaya', $program->penulis);
        $this->assertCount(3, $program->konten);
        $paragrafBlocks = collect($program->konten)->where('type', 'paragraf')->values();
        $gambarBlock = collect($program->konten)->firstWhere('type', 'gambar');
        $this->assertCount(2, $paragrafBlocks);
        $this->assertSame('Sosialisasi pemilahan sampah organik dan anorganik.', $paragrafBlocks[0]['data']['teks']);
        $this->assertSame('Paragraf kedua mengenai tindak lanjut kegiatan.', $paragrafBlocks[1]['data']['teks']);
        $this->assertNotNull($gambarBlock);
        $this->assertSame('Suasana sosialisasi bersama warga.', $gambarBlock['data']['keterangan']);
        Storage::disk('public')->assertExists($gambarBlock['data']['foto']);
        $this->assertCount(1, $program->galeri);
        $this->assertSame('Edukasi Pilah Sampah', $program->galeri[0]['judul']);
        $this->assertSame('Warga mengikuti sosialisasi pemilahan sampah di balai desa.', $program->galeri[0]['keterangan']);
        Storage::disk('public')->assertExists($program->galeri[0]['foto']);

        $this->get(route('program.show', 'pemilahan'))
            ->assertOk()
            ->assertSee('15 JANUARI 2027')
            ->assertSee('Ringkasan singkat pemilahan sampah desa.')
            ->assertSee('OLEH')
            ->assertSee('Tim KKN Sukajaya')
            ->assertSee('Sosialisasi pemilahan sampah organik dan anorganik.')
            ->assertSee('Suasana sosialisasi bersama warga.')
            ->assertSee('Paragraf kedua mengenai tindak lanjut kegiatan.')
            ->assertSee('Edukasi Pilah Sampah')
            ->assertSee('Warga mengikuti sosialisasi pemilahan sampah di balai desa.');
    }

    public function test_admin_bisa_menambah_dan_menghapus_program_kerja_baru(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(\App\Filament\Resources\ProgramFotos\Pages\CreateProgramFoto::class)
            ->fillForm([
                'judul' => 'Bank Sampah Digital',
                'deskripsi' => 'Program pengelolaan bank sampah berbasis aplikasi.',
                'ikon' => 'daur_ulang',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $baru = ProgramFoto::where('kunci', 'bank-sampah-digital')->firstOrFail();

        $this->get('/')
            ->assertOk()
            ->assertSee('Bank Sampah Digital')
            ->assertSee(route('program.show', $baru->kunci), false);

        $this->get(route('program.show', $baru->kunci))
            ->assertOk()
            ->assertSee('Bank Sampah Digital')
            ->assertSee('Program pengelolaan bank sampah berbasis aplikasi.');

        $baru->delete();

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Bank Sampah Digital');

        $this->get(route('program.show', 'bank-sampah-digital'))->assertNotFound();
    }
}

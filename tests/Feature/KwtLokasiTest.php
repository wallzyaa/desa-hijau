<?php

namespace Tests\Feature;

use App\Filament\Resources\KwtLokasis\Pages\CreateKwtLokasi;
use App\Filament\Resources\KwtLokasis\Pages\EditKwtLokasi;
use App\Models\KwtLokasi;
use App\Models\User;
use Database\Seeders\KwtLokasiSeeder;
use Filament\Auth\Pages\Login;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class KwtLokasiTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    public function test_seeder_membuat_tiga_kwt_awal_dan_idempotent(): void
    {
        $this->seed(KwtLokasiSeeder::class);
        $this->assertDatabaseCount('kwt_lokasis', 3);

        $this->seed(KwtLokasiSeeder::class);
        $this->assertDatabaseCount('kwt_lokasis', 3);

        $this->assertSame(
            ['KWT Melati', 'KWT Rosella', 'KWT Dahlia'],
            KwtLokasi::urut()->pluck('nama')->all(),
        );
    }

    public function test_halaman_admin_kwt_hanya_untuk_admin(): void
    {
        $this->get('/admin/kwt-lokasis')->assertRedirect('/admin/login');

        $bukanAdmin = User::factory()->create(['is_admin' => false]);
        $this->actingAs($bukanAdmin)->get('/admin/kwt-lokasis')->assertForbidden();

        $this->actingAs($this->admin())
            ->get('/admin/kwt-lokasis')
            ->assertOk()
            ->assertSee('KWT');
    }

    public function test_admin_yang_sudah_login_bisa_pindah_ke_lahan_kwt_tanpa_login_ulang(): void
    {
        $this->seed(KwtLokasiSeeder::class);
        $admin = User::factory()->create([
            'is_admin' => true,
            'password' => 'rahasia123',
        ]);

        Livewire::test(Login::class)
            ->fillForm([
                'email' => $admin->email,
                'password' => 'rahasia123',
            ])
            ->call('authenticate')
            ->assertHasNoFormErrors();

        $kwt = KwtLokasi::firstOrFail();

        $this->get('/admin')->assertOk();
        $this->get('/admin/kwt-lokasis')->assertOk()->assertSee('KWT');
        $this->get('/admin/kwt-lokasis/create')->assertOk();
        $this->get('/admin/kwt-lokasis/'.$kwt->getRouteKey().'/edit')->assertOk();
    }

    public function test_admin_bisa_tambah_ubah_upload_foto_dan_hapus_kwt(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());

        Livewire::test(CreateKwtLokasi::class)
            ->fillForm([
                'nama' => 'KWT Anggrek',
                'deskripsi' => 'Lahan uji coba tanaman sayuran dan toga.',
                'lokasi_label' => 'Dusun Barat',
                'maps_url' => 'https://maps.google.com/?q=-6.327,107.305',
                'foto' => UploadedFile::fake()->image('kwt.jpg', 1800, 1100),
                'urutan' => 1,
                'aktif' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $kwt = KwtLokasi::where('nama', 'KWT Anggrek')->firstOrFail();

        $this->assertStringStartsWith('kwt/', $kwt->foto);
        Storage::disk('public')->assertExists($kwt->foto);

        Livewire::test(EditKwtLokasi::class, ['record' => $kwt->getRouteKey()])
            ->fillForm([
                'nama' => 'KWT Anggrek Baru',
                'maps_url' => '-6.327, 107.305',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $kwt->refresh();
        $this->assertSame('KWT Anggrek Baru', $kwt->nama);
        $this->assertSame(
            'https://www.google.com/maps/search/?api=1&query=-6.327%2C107.305',
            $kwt->maps_href,
        );

        Livewire::test(EditKwtLokasi::class, ['record' => $kwt->getRouteKey()])
            ->callAction('delete');

        $this->assertDatabaseMissing('kwt_lokasis', ['id' => $kwt->id]);
    }

    public function test_validasi_menolak_url_maps_tidak_aman(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(CreateKwtLokasi::class)
            ->fillForm([
                'nama' => 'KWT Tidak Aman',
                'maps_url' => 'javascript:alert(1)',
                'urutan' => 1,
                'aktif' => true,
            ])
            ->call('create')
            ->assertHasFormErrors(['maps_url']);

        $this->assertDatabaseMissing('kwt_lokasis', ['nama' => 'KWT Tidak Aman']);
    }

    public function test_beranda_menampilkan_tiga_kartu_kwt_di_atas_program_kerja_dengan_link_maps(): void
    {
        $this->seed(KwtLokasiSeeder::class);
        KwtLokasi::where('nama', 'KWT Melati')->update([
            'maps_url' => 'https://maps.google.com/?q=kwt-melati',
        ]);
        KwtLokasi::create([
            'nama' => 'KWT Nonaktif',
            'urutan' => 4,
            'aktif' => false,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder([
                'Kenali tanaman di sekitar desa kita',
                'KWT Melati',
                'KWT Rosella',
                'KWT Dahlia',
                'Program Kerja Desa Hijau',
            ])
            ->assertSee('https://maps.google.com/?q=kwt-melati', false)
            ->assertSee('rel="noopener noreferrer"', false)
            ->assertSee('Lihat di Google Maps')
            ->assertSee('md:grid-cols-12 md:items-center', false)
            ->assertSee('md:col-span-7', false)
            ->assertSee('md:col-span-5', false)
            ->assertSee('md:-ml-10', false)
            ->assertSee('md:-mr-10', false)
            ->assertSee('-mt-8 mx-3', false)
            ->assertDontSee('KWT Nonaktif');
    }

    public function test_section_kwt_disembunyikan_kalau_kosong(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('aria-label="Lahan KWT"', false)
            ->assertSee('Program Kerja Desa Hijau');
    }

    public function test_halaman_detail_kwt_menampilkan_penjelasan_dan_kontak_whatsapp(): void
    {
        $kwt = KwtLokasi::create([
            'nama' => 'KWT Melati',
            'deskripsi' => 'Ringkasan singkat KWT Melati.',
            'penjelasan' => 'Penjelasan lengkap kegiatan budidaya dan jadwal perawatan KWT Melati.',
            'lokasi_label' => 'Dusun Timur',
            'maps_url' => 'https://maps.google.com/?q=kwt-melati',
            'narahubung_nama' => 'Ibu Siti',
            'whatsapp' => '0812-3456-7890',
            'urutan' => 1,
            'aktif' => true,
        ]);

        // Kartu di beranda punya id="kwt" dan tautan ke halaman detail.
        $this->get('/')
            ->assertOk()
            ->assertSee('id="kwt"', false)
            ->assertSee(route('kwt.show', $kwt), false)
            ->assertSee('Baca selengkapnya');

        // Halaman detail menampilkan penjelasan lengkap, narahubung, link WhatsApp, dan Google Maps.
        $response = $this->get(route('kwt.show', $kwt))
            ->assertOk()
            ->assertSee('KWT Melati')
            ->assertSee('Penjelasan lengkap kegiatan budidaya dan jadwal perawatan KWT Melati.')
            ->assertSee('Dusun Timur')
            ->assertSee('Ibu Siti')
            ->assertSee('https://wa.me/6281234567890?text=', false)
            ->assertSee('Hubungi via WhatsApp')
            ->assertSee('https://maps.google.com/?q=kwt-melati', false)
            ->assertSee('href="'.route('home').'#kwt"', false)
            ->assertSee('Kembali ke beranda')
            ->assertDontSee('Lihat katalog tanaman');

        $html = $response->getContent();
        $this->assertSame(1, substr_count($html, 'Hubungi via WhatsApp'));
        $this->assertSame(1, substr_count($html, 'Lihat di Google Maps'));
        $this->assertSame(1, substr_count($html, 'Kembali ke beranda'));

        // Pastikan kartu atas hanya berisi label lokasi, nama, dan deskripsi (tanpa tombol aksi/kembali).
        $matches = [];
        $this->assertSame(1, preg_match('/<section[^>]*aria-label="Ringkasan Lahan KWT"[^>]*>(.*?)<\/section>/s', $html, $matches));
        $heroHtml = $matches[1];
        $this->assertStringNotContainsString('Hubungi via WhatsApp', $heroHtml);
        $this->assertStringNotContainsString('Lihat di Google Maps', $heroHtml);
        $this->assertStringNotContainsString('Kembali ke beranda', $heroHtml);
        $this->assertStringNotContainsString('Dusun Timur', $heroHtml);
        $this->assertStringContainsString('KWT Melati', $heroHtml);
        $this->assertStringContainsString('Ringkasan singkat KWT Melati.', $heroHtml);
    }

    public function test_halaman_detail_kwt_nonaktif_mengembalikan_404_dan_fallback_deskripsi(): void
    {
        $aktif = KwtLokasi::create([
            'nama' => 'KWT Dahlia',
            'deskripsi' => 'Ringkasan dipakai saat penjelasan kosong.',
            'penjelasan' => null,
            'aktif' => true,
        ]);

        $this->get(route('kwt.show', $aktif))
            ->assertOk()
            ->assertSee('Ringkasan dipakai saat penjelasan kosong.')
            ->assertDontSee('Hubungi via WhatsApp');

        $nonaktif = KwtLokasi::create([
            'nama' => 'KWT Tutup',
            'aktif' => false,
        ]);

        $this->get(route('kwt.show', $nonaktif))->assertNotFound();
    }

    public function test_admin_bisa_ubah_penjelasan_dan_whatsapp_kwt(): void
    {
        $kwt = KwtLokasi::create(['nama' => 'KWT Rosella', 'aktif' => true]);
        $this->actingAs($this->admin());

        Livewire::test(EditKwtLokasi::class, ['record' => $kwt->getRouteKey()])
            ->fillForm([
                'penjelasan' => 'Penjelasan terbaru dari panel admin.',
                'narahubung_nama' => 'Ibu Ani',
                'whatsapp' => '085612345678',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $kwt->refresh();
        $this->assertSame('Penjelasan terbaru dari panel admin.', $kwt->penjelasan);
        $this->assertSame('Ibu Ani', $kwt->narahubung_nama);
        $this->assertStringStartsWith('https://wa.me/6285612345678?text=', $kwt->whatsapp_href);

        // Validasi menolak format WhatsApp tidak valid.
        Livewire::test(EditKwtLokasi::class, ['record' => $kwt->getRouteKey()])
            ->fillForm(['whatsapp' => 'abc'])
            ->call('save')
            ->assertHasFormErrors(['whatsapp']);
    }

    public function test_detail_kwt_menampilkan_info_singkat_galeri_dan_tanaman_pilihan(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('kwt/galeri/g1.jpg', 'x');
        Storage::disk('public')->put('kwt/galeri/g2.jpg', 'x');

        $kwt = KwtLokasi::create([
            'nama' => 'KWT Tulip',
            'deskripsi' => 'Kebun percontohan warga.',
            'penjelasan' => 'Penjelasan KWT Tulip.',
            'tahun_berdiri' => '2021',
            'jumlah_anggota' => '25 orang',
            'ketua' => 'Ibu Rina',
            'jadwal_kegiatan' => 'Setiap Sabtu pagi',
            'galeri' => [
                ['foto' => 'kwt/galeri/g1.jpg', 'judul' => 'Kerja Bakti', 'keterangan' => 'Membersihkan kebun bersama.'],
                ['foto' => 'kwt/galeri/g2.jpg', 'judul' => 'Panen Sayur', 'keterangan' => 'Panen perdana kangkung.'],
            ],
            'aktif' => true,
        ]);

        $tanaman = \App\Models\Plant::create(['nama_tanaman' => 'Bayam', 'kategori' => 'Sayuran']);
        $kwt->plants()->attach($tanaman->id);

        $this->get(route('kwt.show', $kwt))
            ->assertOk()
            ->assertSeeInOrder([
                'Tentang KWT Tulip',
                '2021',
                '25 orang',
                'Ibu Rina',
                'Setiap Sabtu pagi',
                'Kontak &amp; Lokasi',
                'Galeri Kegiatan',
                'Kerja Bakti',
                'Panen Sayur',
                'Tanaman di Kebun Kami',
                'Bayam',
                'Kembali ke beranda',
            ], false);
    }

    public function test_detail_kwt_menyembunyikan_info_singkat_galeri_dan_tanaman_bila_kosong(): void
    {
        $kwt = KwtLokasi::create([
            'nama' => 'KWT Minimal',
            'aktif' => true,
        ]);

        $this->get(route('kwt.show', $kwt))
            ->assertOk()
            ->assertDontSee('Tahun berdiri')
            ->assertDontSee('Galeri Kegiatan')
            ->assertDontSee('Tanaman di Kebun Kami');
    }
}

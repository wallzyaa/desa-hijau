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
            ->assertSee('Lahan KWT');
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
        $this->get('/admin/kwt-lokasis')->assertOk()->assertSee('Lahan KWT');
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
                'Lahan KWT',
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
}
